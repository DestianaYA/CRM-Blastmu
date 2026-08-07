<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Order;
use App\Models\Kategori;
use App\Models\Withdraw;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class MitraController extends Controller
{
    public function index()
    {
        $agentId = Auth::id();

        // tampilkan semua client milik agent login
        $user = User::where('agent_id', $agentId)
                    ->role('client')
                    ->get();

        return view('agent.mitra.index', compact('user'));
    }

    public function create()
    {
        
        return view('agent.mitra.create');
    }

    public function order()
{
    $agentId = Auth::id();

    $orders = Order::with(['user', 'message'])
        ->whereHas('user', function ($query) use ($agentId) {
            $query->where('agent_id', $agentId);
        })
        ->latest()
        ->get();

    $totalJumlah = 0;
    $totalKomisi = 0;
    $totalPendapatan = 0;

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

        $order->komisi = $fee;
        $order->pendapatan = $fee * $order->jumlah;

        $totalJumlah += $order->jumlah;
        $totalKomisi += $order->komisi;
        $totalPendapatan += $order->pendapatan;
    }

    // Pakai KomisiService supaya rumusnya SAMA PERSIS dengan halaman withdraw
    $saldoKomisi = app(\App\Services\KomisiService::class)->saldoTersedia($agentId);

    return view('agent.mitra.order', compact(
        'orders',
        'totalJumlah',
        'totalKomisi',
        'totalPendapatan',
        'saldoKomisi'
    ));
}
    public function edit($id)
    {
        $agentId = Auth::id();

        $user = User::where('agent_id', $agentId)
                    ->role('client')
                    ->where('id', $id)
                    ->firstOrFail();

        return view('agent.mitra.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $agentId = Auth::id();

        $user = User::where('agent_id', $agentId)
                    ->role('client')
                    ->where('id', $id)
                    ->firstOrFail();

        $request->validate([
            'name' => 'required|string|max:255',
            'phone_number' => 'nullable|string|max:15',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'address' => 'nullable|string|max:255',
        ]);

        $user->name = $request->name;

        if ($request->hasFile('profile_image')) {

            // hapus gambar lama
            if ($user->profile_image &&
                file_exists(public_path('images/' . $user->profile_image))) {

                unlink(public_path('images/' . $user->profile_image));
            }

            $imageName = time() . '.' .
                        $request->profile_image->extension();

            $request->profile_image->move(
                public_path('images'),
                $imageName
            );

            $user->profile_image = $imageName;
        }

        $user->address = $request->address;
        $user->phone_number = $request->phone_number;

        $user->save();

        return redirect()->route('agent.mitra.index')
            ->with('success', 'User updated successfully');
    }

    public function destroy($id)
    {
        $agentId = Auth::id();

        $user = User::where('agent_id', $agentId)
                    ->role('client')
                    ->where('id', $id)
                    ->firstOrFail();

        if ($user->profile_image &&
            file_exists(public_path('images/' . $user->profile_image))) {

            unlink(public_path('images/' . $user->profile_image));
        }

        $user->delete();

        return redirect()->route('agent.mitra.index')
            ->with('success', 'User deleted successfully');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:15',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'address' => 'required|string|max:500',
        ]);

        $profileImageName = null;

        if ($request->hasFile('profile_image')) {
            $profileImage = $request->file('profile_image');
            $profileImageName = time() . '.' . $profileImage->getClientOriginalExtension();

            $profileImage->move(public_path('images'), $profileImageName);
        }

        $user = new User();

        $user->name = $request->name;
        $user->phone_number = $request->phone_number;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->profile_image = $profileImageName;
        $user->address = $request->address;

        // agent login
        $user->agent_id = Auth::id();
        $user->role = 'client';
        $user->save();

        // auto set role client
        $user->assignRole('client');

        return redirect()->route('agent.mitra.index')
            ->with('success', 'Client created successfully.');
    }
}