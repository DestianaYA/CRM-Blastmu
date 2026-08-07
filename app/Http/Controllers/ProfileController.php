<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Kategori;

class ProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // tampil form profile
    public function edit()
    {
        session()->put('previous_url', url()->previous());

        // user login
        $user = Auth::user();

        // hitung total member/client milik agent
        $totalMember = User::where('agent_id', $user->id)
                            ->role('client')
                            ->count();

        // cari kategori berdasarkan jumlah anggota
        $kategori = Kategori::where('jumlah_anggota', '<=', $totalMember)
                            ->orderBy('jumlah_anggota', 'desc')
                            ->first();

        // nama kategori
        $memberKategori = $kategori ? $kategori->name : '-';

        return view('profile.edit', compact(
            'user',
            'totalMember',
            'memberKategori'
        ));
    }

    // update profile
    public function update(Request $request)
    {
        $user = Auth::user();

        // validasi
        $request->validate([
            'name' => 'required|string|max:255',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'phone_number' => 'nullable|string|max:15',
            'address' => 'nullable|string|max:255',
        ]);

        // update data
        $user->name = $request->name;
        $user->phone_number = $request->phone_number;
        $user->address = $request->address;

        // upload foto
        if ($request->hasFile('profile_image')) {

            // hapus foto lama jika ada
            if ($user->profile_image && file_exists(public_path('images/' . $user->profile_image))) {
                unlink(public_path('images/' . $user->profile_image));
            }

            $imageName = time() . '.' . $request->profile_image->extension();

            $request->profile_image->move(
                public_path('images'),
                $imageName
            );

            $user->profile_image = $imageName;
        }

        $user->save();

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Data berhasil di update');
    }
}