<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class HomeController extends Controller
{
    public function index()
    {
        return view('landingpage');
    }
    public function reset()
    {
        return view('reset');
    }
    public function updatePassword(Request $request) 
   {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required|min:6|confirmed',
    ]);

    $user = User::where('email', $request->email)->first();

    if (!$user) {
        return back()->with('error', 'Email tidak ditemukan');
    }

    $user->password = Hash::make($request->password);
    $user->save();

    return redirect('/login')->with(
        'success',
        'Password berhasil diubah'
    );
    }
    public function home()
    {
        switch (Auth::user()->role) {
            case 'superadmin':
                return redirect()->route('superadmin.dashboard');
            case 'admin':
                return redirect()->route('admin.dashboard');
            case 'agent':
                return redirect()->route('agent.dashboard');
            case 'client':
                return redirect()->route('client.dashboard');
            default:
                return redirect()->route('landingpage');
        }
    }
}
