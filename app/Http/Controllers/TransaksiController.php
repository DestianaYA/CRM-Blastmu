<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use App\Models\Kategori;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('user')
            ->where('status', 'success');

        // Filter periode
        if ($request->filled('period')) {
            $query->where('time', '>=', now()->subDays((int) $request->period));
        }

        $orders = $query->orderBy('time', 'desc')->get();

        $rekap = [];

        foreach ($orders as $order) {

            $tanggal = date('Y-m-d', strtotime($order->time));

            // Omset transaksi
            $omset = $order->harga * $order->jumlah;

            // Default fee per item
            $fee = 0;

            // Ambil user yang melakukan transaksi
            $user = $order->user;

            // Hanya client yang menghasilkan komisi agent
            if ($user && $user->hasRole('client') && !empty($user->agent_id)) {

                // Hitung jumlah client milik agent
                $totalMember = User::where('agent_id', $user->agent_id)
                    ->role('client')
                    ->count();

                // Ambil kategori berdasarkan jumlah member
                $kategori = Kategori::where('jumlah_anggota', '<=', $totalMember)
                    ->orderByDesc('jumlah_anggota')
                    ->first();

                $fee = $kategori ? $kategori->fee : 0;
            }

            // Komisi agent = fee × jumlah pesan
            $komisi = $fee * $order->jumlah;

            // Profit platform
            $profit = $omset - $komisi;

            // Rekap per hari
            if (!isset($rekap[$tanggal])) {
                $rekap[$tanggal] = [
                    'tanggal' => date('d-m-Y', strtotime($tanggal)),
                    'total_transaksi' => 0,
                    'total_item' => 0,
                    'omset' => 0,
                    'komisi' => 0,
                    'profit' => 0,
                ];
            }

            $rekap[$tanggal]['total_transaksi']++;
            $rekap[$tanggal]['total_item'] += $order->jumlah;
            $rekap[$tanggal]['omset'] += $omset;
            $rekap[$tanggal]['komisi'] += $komisi;
            $rekap[$tanggal]['profit'] += $profit;
        }

        $rekap = collect($rekap)->sortKeysDesc();

        return view('superadmin.pendapatan', compact('rekap'));
    }
}