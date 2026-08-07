<?php

namespace App\Http\Controllers;

use NumberFormatter;
use Illuminate\Http\Request;
use App\Models\Message;
use App\Models\TopUp;
use App\Models\Balance;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function __construct()
    {
        // Apply middleware to check if the user is 'agent' or 'client'
        $this->middleware('role:agent,client')->only(['create', 'store']);
    }

    public function calculateBalance($userId)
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

    public function create()
    {
        $user = Auth::user();
        $balance = $this->calculateBalance($user->id);
        $balanceNominal = $balance;

        if ($user->role == 'agent') {
            return view('agent.form.create', compact('balanceNominal'));
        } elseif ($user->role == 'client') {
            return view('client.form.create', compact('balanceNominal'));
        }

        abort(403, 'Unauthorized action.');
    }

    public function store(Request $request)
    {
        \Log::info('Store method accessed by user: ' . auth()->id());

        $request->validate([
            'name' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        Message::create([
            'user_id' => auth()->id(),
            'name' => $request->name,
            'message' => $request->message,
        ]);

        return redirect()->route('form.create')->with('success', 'Message sent successfully!');
    }
}
