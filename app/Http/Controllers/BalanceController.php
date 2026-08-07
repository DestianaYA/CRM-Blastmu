<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class BalanceController extends Controller
{
    public function showBalance()
    {
        $user = Auth::user();

        if ($user) {

            $balanceNominal = $user->balance
                ? $user->balance->nominal
                : 0;

            return view('balance.show', compact('balanceNominal'));
        }

        return redirect()->route('login');
    }

    public function show($id)
    {
        $user = User::find($id);

        $balance = $user->balance;

        return view('user.show', compact('balance'));
    }
}