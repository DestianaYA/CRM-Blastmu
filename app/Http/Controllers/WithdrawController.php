<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Withdraw;
use App\Services\MidtransPayoutService;
use App\Services\KomisiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class WithdrawController extends Controller
{
    protected MidtransPayoutService $payoutService;
    protected KomisiService $komisiService;

    public function __construct(MidtransPayoutService $payoutService, KomisiService $komisiService)
    {
        $this->payoutService = $payoutService;
        $this->komisiService = $komisiService;
    }

    public function index()
    {
        $agent = Auth::user();

        $saldoKomisi = $this->komisiService->saldoTersedia($agent->id);
        $withdrawals = $this->komisiService->riwayatWithdraw($agent->id);

        return view('agent.withdraw.index', compact('saldoKomisi', 'withdrawals'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nominal'          => 'required|numeric|min:10000',
            'bank_code'        => 'required|string',
            'bank_account'     => 'required|string|max:50',
            'beneficiary_name' => 'required|string|max:100',
        ]);

        $agent      = Auth::user();
        $nominal    = (float) $request->nominal;
        $wantsJson  = $request->wantsJson() || $request->ajax();

        try {
            // Semua pengecekan saldo + pembuatan record withdraw dibungkus transaction
            // dan menggunakan row locking, supaya 2 request withdraw yang masuk
            // bersamaan tidak sama-sama lolos validasi saldo (race condition).
            $withdraw = DB::transaction(function () use ($agent, $nominal, $request) {

                // Kunci baris user agent selama transaction berjalan
                User::whereKey($agent->id)->lockForUpdate()->first();

                $saldoTersedia = $this->komisiService->saldoTersedia($agent->id);

                if ($nominal > $saldoTersedia) {
                    throw new \RuntimeException('SALDO_TIDAK_CUKUP');
                }

                // Simpan permintaan withdraw sebagai 'pending' SEBELUM hit ke Midtrans,
                // supaya saldo langsung "tereservasi" dan tidak bisa dipakai dobel
                // oleh request lain (asalkan KomisiService::saldoTersedia() juga
                // mengurangi withdraw berstatus pending/processing, bukan cuma approved).
                return Withdraw::create([
                    'agent_id'        => $agent->id,
                    'total_komisi'    => $saldoTersedia,
                    'jumlah_withdraw' => $nominal,
                    'sisa_komisi'     => $saldoTersedia - $nominal,
                    'status'          => 'pending',
                    'bank_name'       => $request->bank_code,
                    'nomor_rekening'  => $request->bank_account,
                    'atas_nama'       => $request->beneficiary_name,
                ]);
            });

        } catch (\RuntimeException $e) {
            if ($e->getMessage() === 'SALDO_TIDAK_CUKUP') {
                $msg = 'Saldo komisi tidak mencukupi.';
                return $wantsJson
                    ? response()->json(['success' => false, 'message' => $msg], 422)
                    : back()->with('error', $msg);
            }
            throw $e;
        }

        // Panggil Midtrans SETELAH transaction DB commit, supaya kunci row
        // tidak ditahan selama menunggu response API eksternal.
        $result = $this->payoutService->createPayout([
            'beneficiary_name'    => $request->beneficiary_name,
            'beneficiary_account' => $request->bank_account,
            'beneficiary_bank'    => $request->bank_code,
            'beneficiary_email'   => $agent->email,
            'amount'              => $nominal,
            'notes'               => "[agent:{$agent->id}] Withdraw komisi #{$withdraw->id}",
        ]);

        $payoutData  = $result['data']['payouts'][0] ?? null;
        $isSimulated = $result['simulated'] ?? false;

        if (!$result['success'] || !$payoutData) {
            // Gagal dikirim ke Midtrans -> tandai failed supaya saldo tidak tereservasi lagi
            $withdraw->update([
                'status'           => 'failed',
                'response_payload' => $result,
                'keterangan'       => 'Withdraw gagal diproses oleh payment gateway.',
            ]);

            $msg = 'Withdraw gagal diproses. Silakan coba lagi.';
            return $wantsJson
                ? response()->json(['success' => false, 'message' => $msg], 422)
                : back()->with('error', $msg);
        }

        // Berhasil dikirim ke Midtrans, tapi status FINAL tetap menunggu webhook
        // (kecuali mode simulasi, yang langsung kita anggap approved).
        $withdraw->update([
            'status'           => $isSimulated ? 'approved' : 'processing',
            'reference_no'     => $payoutData['reference_no'] ?? null,
            'response_payload' => $result,
            'is_simulated'     => $isSimulated,
            'processed_at'     => $isSimulated ? now() : null,
        ]);

        $saldoBaru = $this->komisiService->saldoTersedia($agent->id);

        $successMsg = $isSimulated
            ? 'Permintaan withdraw berhasil diajukan (mode simulasi — akun Payout belum aktif).'
            : 'Permintaan withdraw berhasil diajukan dan sedang diproses.';

        if ($wantsJson) {
            return response()->json([
                'success'         => true,
                'message'         => $successMsg,
                'formatted_saldo' => number_format($saldoBaru, 0, ',', '.'),
                'saldo_raw'       => (int) $saldoBaru,
                'simulated'       => $isSimulated,
                'reference_no'    => $withdraw->reference_no,
            ]);
        }

        return back()->with('success', $successMsg);
    }

    /**
     * Endpoint webhook Midtrans Payout untuk mengonfirmasi status final
     * (approved/rejected) setelah payout diproses secara async.
     * Daftarkan route ini TANPA middleware auth, tapi verifikasi signature
     * dari Midtrans sebelum memproses.
     */
    public function handleCallback(Request $request)
    {
        $referenceNo = $request->input('reference_no');
        $status      = $request->input('status'); // sesuaikan dengan payload asli Midtrans

        $withdraw = Withdraw::where('reference_no', $referenceNo)->first();

        if (!$withdraw) {
            Log::warning('Withdraw callback: reference_no tidak ditemukan', ['reference_no' => $referenceNo]);
            return response()->json(['message' => 'not found'], 404);
        }

        $withdraw->update([
            'status'           => $status === 'completed' ? 'approved' : 'rejected',
            'response_payload' => array_merge($withdraw->response_payload ?? [], ['callback' => $request->all()]),
            'processed_at'     => now(),
        ]);

        return response()->json(['message' => 'ok']);
    }
}
