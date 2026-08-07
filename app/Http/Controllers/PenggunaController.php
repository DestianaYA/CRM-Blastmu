<?php

namespace App\Http\Controllers;

use App\Http\Controllers;
use App\Models\TopUp;
use App\Models\Balance;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Number;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
 
class PenggunaController extends Controller
{
    public function pengguna(Request $request)
    {
        $query = User::with([
                'balance',
                'latestOrder'
            ])
            ->whereIn('role', ['agent', 'client']);

        // Filter Role
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        // Filter Periode
        if ($request->filled('period')) {
            $query->where('created_at', '>=', now()->subDays((int) $request->period));
        }

        $users = $query->latest()->get();

        return view('superadmin.pengguna', compact('users'));
    }
}