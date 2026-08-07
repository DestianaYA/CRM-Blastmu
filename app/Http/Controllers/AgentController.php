<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Controllers;
use App\Models\Balance;
use App\Models\Kontent;
use App\Models\Order;
use App\Models\Withdraw;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AgentController extends Controller
{
    public function index()
    {
        $users = User::all(); // Mengambil semua data pengguna
        return view('agent.mitra.index', compact('users'));
    }
    public function __construct()
    {
        $this->middleware('auth');
    
        $this->middleware(function ($request, $next) {
            $user = Auth::user();
    
            if ($user) {
                $kontents = Kontent::forRole($user->role)
                    ->latest()
                    ->limit(10)
                    ->get();
    
                view()->share('kontents', $kontents);
            }
    
            return $next($request);
        });
    }
    public function dashboard()
    {
        return view('agent.dashboard');
    }
    public function pesan()
    {
        $userId = Auth::id();
        $device = \App\Models\WhatsappDevice::where('user_id', $userId)->first();
        $hasDevice = !is_null($device);
        
        $conversations = [];
        if ($hasDevice) {
            $conversations = \App\Models\Conversation::where('user_id', $userId)
                ->where('device_id', $device->id)
                ->with('contact')
                ->orderBy('last_message_at', 'desc')
                ->get();
        }

        $contacts = \App\Models\Contact::where('user_id', $userId)->orderBy('name', 'asc')->get();

        return view('agent.pesan', compact('hasDevice', 'device', 'conversations', 'contacts'));
    }
    public function order()
    {
        $orders = Order::with('message')
            ->where('user_id', Auth::user()->id)
            ->orderBy('time', 'desc')
            ->get();

        return view('agent.transaksi', compact('orders'));
    }
    public function topups()
    {
        return view('agent.topup');
    }
    public function form()
    {
        return view('agent.form.create');
    }
    public function transaksi()
    {
        return view('agent.orders');
    }
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('/');
    }
    public function showBalance()
    {
        \App\Http\Controllers\TopUpController::checkAndUpdatePendingTopUps();
        $balanceAmount = Auth::user()->balance?->nominal ?? 0;
        return view('agent.dashboard', compact('balanceAmount'));
    }
    public function agentBalance($userId)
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
    public function agent()
    {
        $user = Auth::user();
        $balance = $this->agentBalance($user->id);
        $balanceAmount = $balance;
        return view('agent.dashboard', compact('balanceAmount'));
    }
    public function komisi(KomisiService $komisiService)   // <-- inject di sini
    {
        $agent = Auth::user();

        $saldoKomisi = $komisiService->saldoTersedia($agent->id);
        $withdrawals = $komisiService->riwayatWithdraw($agent->id);

        return view('agent.komisi', compact('saldoKomisi', 'withdrawals'));
    }
}
