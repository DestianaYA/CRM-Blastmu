<?php

namespace App\Http\Controllers;

use App\Models\Kontent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KontentController extends Controller
{
    public function index()
    {
        $kontents = Kontent::latest()->get();

        return view('admin.kontent', compact('kontents'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'notif' => 'nullable|string',
            'sk'    => 'nullable|string',
            'type'  => 'required|in:info,price_change,new_feature,maintenance',
            'role'  => 'required|in:agent,client',
        ]);

        Kontent::create([
            'role'    => $request->role,
            'notif'   => $request->notif,
            'sk'      => $request->sk,
            'type'    => $request->type,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('kontent')
            ->with('success', 'Kontent berhasil dikirim.');
    }

    public function destroy($id)
    {
        Kontent::findOrFail($id)->delete();

        return redirect()->route('kontent')
            ->with('success', 'Kontent berhasil dihapus.');
    }
}