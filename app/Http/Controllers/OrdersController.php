<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Balance;
use App\Models\Message;
use App\Models\Harga;
use App\Models\WhatsappDevice;
use App\Services\FonnteService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\IOFactory;

class OrdersController extends Controller
{
    protected $fonnteService;

    public function __construct(FonnteService $fonnteService)
    {
        $this->fonnteService = $fonnteService;
    }

    // =========================
    // HITUNG & UPDATE BALANCE
    // =========================
    public function toBalance($userId)
    {
        \App\Http\Controllers\TopUpController::checkAndUpdatePendingTopUps($userId);

        $totalTopUp = DB::table('top_ups')
            ->where('user_id', $userId)
            ->where('status', 'success')
            ->sum('nominal');

        $totalOrderCost = DB::table('orders')
            ->where('user_id', $userId)
            ->where('status', 'success')
            ->sum(DB::raw('harga * jumlah'));

        $nominal = $totalTopUp - $totalOrderCost;

        $balance = Balance::updateOrCreate(
            ['user_id' => $userId],
            ['nominal' => $nominal]
        );

        return $balance->nominal;
    }

    // =========================
    // CREATE ORDER (STORE)
    // =========================
    public function store(Request $request)
    {
        $request->validate([
            'message_id' => 'required|exists:messages,id',
            'format' => 'required|in:csv,txt,xls,xlsx,other',
            'fileUpload' => 'required_unless:format,other|file',
            'date' => 'nullable|date',
            'time' => 'nullable',
        ]);


        $user = Auth::user();

        // 1. Ambil pesan & target
        $messageObj = Message::findOrFail($request->message_id);
        $messageText = $messageObj->message;

        $numbers = $this->extractPhoneNumbers($request);

        if (empty($numbers)) {
            return back()->withErrors(['fileUpload' => 'Tidak ditemukan nomor HP valid dalam input Anda.']);
        }

        // 2. Ambil WhatsApp Device yang aktif/connected
        $device = WhatsappDevice::where('user_id', $user->id)
            ->where('is_active', true)
            ->first();

        if (!$device) {
            $device = WhatsappDevice::where('user_id', $user->id)
                ->where('status', 'connected')
                ->first();
        }

        if (!$device) {
            $device = WhatsappDevice::where('user_id', $user->id)->first();
        }

        if (!$device) {
            $device = WhatsappDevice::where('user_id', $user->id)->first();
        }

        if (!$device) {
            return back()->withErrors(['message_id' => 'Tidak ada device WhatsApp yang terhubung. Pastikan Anda menambahkan device terlebih dahulu.']);
        }

        // 3. Proses Penjadwalan (jika ada input date dan time)
        $scheduleTimestamp = null;
        $orderTime = now();

        if ($request->filled('date') && $request->filled('time')) {
            try {
                // Parse date dan time dalam timezone aplikasi (Asia/Jakarta / GMT+7)
                $scheduleCarbon = \Carbon\Carbon::createFromFormat('Y-m-d H:i', $request->date . ' ' . $request->time, 'Asia/Jakarta');

                if ($scheduleCarbon->isPast()) {
                    return back()->withErrors(['date' => 'Waktu terjadwal harus di masa depan.']);
                }

                $scheduleTimestamp = $scheduleCarbon->timestamp;
                $orderTime = $scheduleCarbon;
            } catch (\Exception $e) {
                return back()->withErrors(['date' => 'Format tanggal atau waktu tidak valid.']);
            }
        }

        // 4. Hitung harga per pesan
        $hargaRecord = Harga::first();
        $pricePerMessage = $hargaRecord ? (float) $hargaRecord->harga : 100.0;

        $totalCost = $pricePerMessage * count($numbers);

        // 5. Cek awal apakah saldo mencukupi
        $balance = Balance::where('user_id', $user->id)->first();
        $balanceNominal = $balance ? $balance->nominal : 0;
        if ($balanceNominal < $totalCost) {
            return back()->withErrors(['fileUpload' => 'Saldo Anda tidak mencukupi untuk melakukan broadcast. Total biaya: Rp ' . number_format($totalCost, 0, ',', '.') . ', Saldo: Rp ' . number_format($balanceNominal, 0, ',', '.')]);
        }

        // 6. Kirim ke Fonnte API terlebih dahulu untuk memastikan broadcast berhasil diproses/dijadwalkan
        $chunks = array_chunk($numbers, 50);
        $allSuccess = true;
        $responseReasons = [];

        foreach ($chunks as $chunk) {
            $messagesPayload = [];
            foreach ($chunk as $index => $num) {
                $msgData = [
                    'target'  => $num,
                    'message' => $messageText,
                    'delay'   => (string) ($index + 1), // Differentiated delay: '1', '2', '3', etc.
                ];
                if ($scheduleTimestamp) {
                    $msgData['schedule'] = $scheduleTimestamp;
                }
                $messagesPayload[] = $msgData;
            }
            $response = $this->fonnteService->sendBulkMessages($device->device_token, $messagesPayload);

            if (empty($response['status'])) {
                $allSuccess = false;
                $responseReasons[] = $response['reason'] ?? 'Gagal menghubungi Fonnte API';
                Log::error('Fonnte send broadcast failure', [
                    'response' => $response,
                    'targets' => $chunk
                ]);
            }
        }

        // Jika seluruh pengiriman ke Fonnte gagal total, batalkan pemotongan saldo dan kembalikan error
        if (!$allSuccess && count($responseReasons) === count($chunks)) {
            return back()->withErrors(['fileUpload' => 'Gagal melakukan broadcast: ' . implode(', ', array_unique($responseReasons))]);
        }

        // 7. Jika berhasil terkirim ke Fonnte, potong saldo secara atomik dan buat catatan order
        try {
            DB::transaction(function () use ($user, $numbers, $messageObj, $pricePerMessage, $totalCost, $orderTime) {
                // Lock & kurangi saldo
                $balance = Balance::where('user_id', $user->id)->lockForUpdate()->first();
                if (!$balance) {
                    $balance = Balance::create([
                        'user_id' => $user->id,
                        'nominal' => 0
                    ]);
                }

                if ($balance->nominal < $totalCost) {
                    throw new \Exception('Saldo Anda tidak mencukupi. Total biaya: Rp ' . number_format($totalCost, 0, ',', '.'));
                }

                $balance->nominal -= $totalCost;
                $balance->save();

                // Simpan transaksi order
                Order::create([
                    'user_id' => $user->id,
                    'message_id' => $messageObj->id,
                    'status' => 'success',
                    'harga' => $pricePerMessage,
                    'jumlah' => count($numbers),
                    'time' => $orderTime,
                ]);
            });

            if ($scheduleTimestamp) {
                return back()->with('success', 'Pesan broadcast berhasil dijadwalkan ke ' . count($numbers) . ' kontak pada tanggal ' . $orderTime->format('d-m-Y H:i') . '.');
            }

            return back()->with('success', 'Pesan broadcast berhasil dikirim ke ' . count($numbers) . ' kontak.');
        } catch (\Exception $e) {
            Log::error('Deduct balance and save order error: ' . $e->getMessage());
            return back()->withErrors(['fileUpload' => $e->getMessage()]);
        }
    }

    private function extractPhoneNumbers(Request $request)
    {
        $rawTokens = [];

        if ($request->format === 'other') {
            // Split raw typed input
            $rawTokens = preg_split('/[\r\n,;\t|]+/', $request->otherFormat, -1, PREG_SPLIT_NO_EMPTY);
        } else {
            if (!$request->hasFile('fileUpload')) {
                return [];
            }
            $file = $request->file('fileUpload');
            $filePath = $file->getRealPath();
            $extension = strtolower($file->getClientOriginalExtension());

            if (in_array($extension, ['csv', 'xls', 'xlsx'])) {
                try {
                    $spreadsheet = IOFactory::load($filePath);
                    $worksheet = $spreadsheet->getActiveSheet();
                    // Pass false as the third parameter to get raw values, preventing scientific notation formatted string
                    $rows = $worksheet->toArray(null, true, false);

                    foreach ($rows as $row) {
                        foreach ($row as $cell) {
                            if ($cell !== null) {
                                $val = trim((string) $cell);
                                if ($val !== '') {
                                    $rawTokens[] = $val;
                                }
                            }
                        }
                    }
                } catch (\Exception $e) {
                    Log::error('Failed to parse spreadsheet file: ' . $e->getMessage());
                    return [];
                }
            } else {
                // For txt or other text files, read and split by common delimiters
                $content = file_get_contents($filePath);
                $rawTokens = preg_split('/[\r\n,;\t|]+/', $content, -1, PREG_SPLIT_NO_EMPTY);
            }
        }

        $numbers = [];
        foreach ($rawTokens as $token) {
            $val = trim($token);
            if (is_numeric($val) && strpos($val, '.') !== false) {
                $val = explode('.', $val)[0];
            }

            $cleaned = preg_replace('/[^0-9]/', '', $val);

            // Normalisasi ke format 62...
            if (str_starts_with($cleaned, '0')) {
                $cleaned = '62' . substr($cleaned, 1);
            } elseif (str_starts_with($cleaned, '8')) {
                $cleaned = '62' . $cleaned;
            }

            // Validasi nomor HP: harus berawalan '62' setelah normalisasi, dengan panjang 9-15 digit
            if (str_starts_with($cleaned, '62') && strlen($cleaned) >= 9 && strlen($cleaned) <= 15) {
                $numbers[] = $cleaned;
            }
        }

        return array_values(array_unique($numbers));
    }
}
