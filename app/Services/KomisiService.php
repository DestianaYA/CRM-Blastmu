<?php

namespace App\Services;

use App\Models\User;
use App\Models\Order;
use App\Models\Kategori;
use App\Models\Withdraw;
use Illuminate\Support\Collection;

class KomisiService
{
    /**
     * Total pendapatan komisi agent dari seluruh order client-nya.
     * Logika ini disalin dari MitraController::order().
     */
    public function totalPendapatan(int $agentId): float
    {
        $orders = Order::with('user')
            ->whereHas('user', function ($query) use ($agentId) {
                $query->where('agent_id', $agentId);
            })
            ->get();

        $total = 0;

        foreach ($orders as $order) {
            $fee = 0;

            if ($order->user && $order->user->hasRole('client') && !empty($order->user->agent_id)) {
                $totalMember = User::where('agent_id', $order->user->agent_id)
                    ->role('client')
                    ->count();

                $kategori = Kategori::where('jumlah_anggota', '<=', $totalMember)
                    ->orderByDesc('jumlah_anggota')
                    ->first();

                $fee = $kategori ? $kategori->fee : 0;
            }

            $total += $fee * $order->jumlah;
        }

        return $total;
    }

    /**
     * Total withdraw yang mengunci/mengurangi saldo, diambil dari tabel LOKAL `withdraws`.
     *
     * Status yang dihitung:
     * - pending    : baru diajukan, belum dikirim ke payment gateway
     * - processing : sudah dikirim ke Midtrans, menunggu konfirmasi webhook
     * - approved   : sudah selesai/cair
     *
     * Status 'failed' dan 'rejected' TIDAK dihitung karena dananya batal ditarik
     * dan otomatis kembali tersedia.
     */
    public function totalWithdrawn(int $agentId): float
    {
        return (float) Withdraw::where('agent_id', $agentId)
            ->whereIn('status', ['pending', 'processing', 'approved'])
            ->sum('jumlah_withdraw');
    }

    /**
     * Saldo komisi yang masih bisa di-withdraw = pendapatan - yang sudah/sedang ditarik.
     */
    public function saldoTersedia(int $agentId): float
    {
        return $this->totalPendapatan($agentId) - $this->totalWithdrawn($agentId);
    }

    /**
     * Riwayat withdraw untuk ditampilkan di tabel, diambil dari tabel LOKAL `withdraws`.
     */
    public function riwayatWithdraw(int $agentId): Collection
    {
        return Withdraw::where('agent_id', $agentId)
            ->latest()
            ->get();
    }
}