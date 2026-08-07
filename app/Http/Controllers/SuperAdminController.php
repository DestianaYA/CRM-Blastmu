<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\User;
use App\Models\TopUp;
use App\Models\Kategori;

class SuperAdminController extends Controller
{
    /**
     * Menampilkan halaman utama sesuai dengan peran pengguna.
     *
     * @return \Illuminate\Http\Response
     */
    public function __construct() {
        $this->middleware('auth');
    }
    public function dashboard(Request $request)
{    

    // Statistik Dashboard
    $totalUsers = User::count();
    $totalTopups = TopUp::count();
    $successfulTopupsSum = TopUp::where('status', 'success')->sum('nominal');
    $totalOrders = Order::count();

    $topups = TopUp::with('user')->latest()->limit(50)->get();

    // Query Order
    $query = Order::with('user')
        ->where('status', 'success');

    // Filter periode (opsional)
    if ($request->filled('period')) {
        $query->where('time', '>=', now()->subDays((int) $request->period));
    }

    $orders = $query->orderBy('time', 'desc')->get();
// Rekap Pendapatan
$rekap = [];

foreach ($orders as $order) {

    $tanggal = date('Y-m-d', strtotime($order->time));

    // Omset transaksi
    $omset = $order->harga * $order->jumlah;

    // Default fee per item
    $fee = 0;

    // User yang melakukan transaksi
    $user = $order->user;

    // Hitung komisi hanya untuk client yang memiliki agent
    if ($user && $user->hasRole('client') && !empty($user->agent_id)) {

        // Jumlah client yang dimiliki agent
        $totalMember = User::where('agent_id', $user->agent_id)
            ->role('client')
            ->count();

        // Ambil kategori berdasarkan jumlah member
        $kategori = Kategori::where('jumlah_anggota', '<=', $totalMember)
            ->orderByDesc('jumlah_anggota')
            ->first();

        $fee = $kategori ? $kategori->fee : 0;
    }

    // Komisi agent
    $komisi = $fee * $order->jumlah;

    // Profit platform
    $profit = $omset - $komisi;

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

// Urutkan berdasarkan tanggal terbaru
$rekap = collect($rekap)->sortKeysDesc();
// ======================
// Ringkasan Dashboard
// ======================
$totalTransaksi = collect($rekap)->sum('total_transaksi');
$totalItem      = collect($rekap)->sum('total_item');
$totalOmset     = collect($rekap)->sum('omset');
$totalKomisi    = collect($rekap)->sum('komisi');
$totalProfit    = collect($rekap)->sum('profit');
// ======================
// Rekap Pertumbuhan Pengguna (Agent & Client)
// ======================

$userQuery = User::query();

if ($request->filled('period')) {
    $userQuery->where('created_at', '>=', now()->subDays((int) $request->period));
}

$userData = $userQuery
    ->selectRaw('DATE(created_at) as tanggal')
    ->selectRaw("
        SUM(CASE
            WHEN EXISTS (
                SELECT 1
                FROM model_has_roles mhr
                JOIN roles r ON r.id = mhr.role_id
                WHERE mhr.model_id = users.id
                AND r.name = 'agent'
            )
            THEN 1 ELSE 0
        END) as agent
    ")
    ->selectRaw("
        SUM(CASE
            WHEN EXISTS (
                SELECT 1
                FROM model_has_roles mhr
                JOIN roles r ON r.id = mhr.role_id
                WHERE mhr.model_id = users.id
                AND r.name = 'client'
            )
            THEN 1 ELSE 0
        END) as client
    ")
    ->groupBy('tanggal')
    ->orderBy('tanggal')
    ->get();

$userGrowth = [];

foreach ($userData as $item) {
    $userGrowth[] = [
        'tanggal' => date('d-m-Y', strtotime($item->tanggal)),
        'agent'   => (int) $item->agent,
        'client'  => (int) $item->client,
    ];
}
// Ringkasan User
$totalUser = User::count();
$totalAgent = User::role('agent')->count();
$totalClient = User::role('client')->count();
return view('superadmin.dashboard', compact(
    'totalUsers',
    'totalTopups',
    'successfulTopupsSum',
    'totalOrders',
    'topups',
    'orders',
    'rekap',
    'totalTransaksi',
    'totalItem',
    'totalOmset',
    'totalKomisi',
    'totalProfit',

    // Dashboard Pengguna
    'userGrowth',
    'totalUser',
    'totalAgent',
    'totalClient'
));
} // <-- dashboard selesai

public function logout(Request $request)
{
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('/');
}
}