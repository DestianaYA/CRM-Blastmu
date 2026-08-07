<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use App\Models\TopUp;
use App\Models\Balance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class BroadcastController extends Controller
{
    public function realtime()
    {
        $user = Auth::user();
        $balanceNominal = $this->getBalance($user->id);

        // ambil data messages sesuai user yang login
        $messages = Message::where('user_id', $user->id)->get();

        if ($user->hasRole('agent')) {
            Log::info('User is agent');
            return view('agent.broadcast.realtime', compact('balanceNominal', 'messages'));
        }

        return view('client.broadcast.realtime', compact('balanceNominal', 'messages'));
    }

    public function terjadwal()
    {
        $user = Auth::user();
        $balanceNominal = $this->getBalance($user->id);

        $messages = Message::where('user_id', $user->id)
            ->latest()
            ->get();

        Log::info('User:', ['user' => $user]);
        Log::info('User Role IDs:', ['role_ids' => $user->roles->pluck('id')]);
        Log::info('Role Names:', ['roles' => $user->roles->pluck('name')]);
        Log::info('User Role Check for Agent:', ['hasRoleAgent' => $user->hasRole('agent')]);

        if ($user->hasRole('agent')) {
            Log::info('User is agent');

            return view('agent.broadcast.terjadwal', compact('balanceNominal', 'messages'));
        }

        Log::info('User is client');

        return view('client.broadcast.terjadwal', compact('balanceNominal', 'messages'));
    }

    public function formatBalance()
    {
        $user = Auth::user();
        $balance = $this->getBalance($user->id);

        // Perform any additional operations needed for formatBalance
    }

    private function getBalance($userId)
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
}
