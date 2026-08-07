<?php

namespace App\Http\Controllers;

use App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Number;
use Illuminate\Support\Facades\DB;
use App\Models\TopUp;
use App\Models\Balance;
use App\Models\Kontent;

class ClientController extends Controller
{
    /**
     * Menampilkan halaman utama sesuai dengan peran pengguna.
     *
     * @return \Illuminate\Http\Response
     */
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
    public function topup()
    {
        return view('client.topup');
    }
    public function dashboard()
    {
        return view('client.dashboard');
    }
    public function pesan()
    {
        $user = Auth::user();
        $balance = DB::table('top_ups')
            ->where('user_id', $user->id)
            ->where('status', 'success')
            ->sum('nominal') - DB::table('orders')
            ->where('user_id', $user->id)
            ->where('status', 'success')
            ->sum(DB::raw('harga * jumlah'));

        $userId = $user->id;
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

        return view('client.pesan', [
            'balancenominal' => $balance,
            'hasDevice' => $hasDevice,
            'device' => $device,
            'conversations' => $conversations,
            'contacts' => $contacts
        ]);
    }
    public function awal()
    {
        $user = Auth::user();
        $roleContent = Kontent::where('role', $user->role)->first(); // Mendapatkan data sesuai role user
        return view('client.dashboard', [
            'roleContent' => $roleContent,
        ]);
    }
    public function back()
    {
        return view('client.dashboard');
    }
    public function transaksi()
    {
        $orders = \App\Models\Order::with('message')
            ->where('user_id', Auth::user()->id)
            ->orderBy('time', 'desc')
            ->get();

        return view('client.transaksi', compact('orders'));
    }
    public function whatsapp()
    {
        return view('client.whatsapp-qr');
    }
    public function create()
    {
        $user = Auth::user();
        return view('client.profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        // Validasi data input
        $request->validate([
            'name' => 'required|string|max:255',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'phone_number' => 'nullable|string|max:15',
            'address' => 'nullable|string|max:255',
        ]);

        // Update data user
        $user->name = $request->name;
        $user->phone_number = $request->phone_number;
        $user->address = $request->address;

        if ($request->hasFile('profile_image')) {
            $imageName = time() . '.' . $request->profile_image->extension();
            $request->profile_image->move(public_path('images'), $imageName);
            $user->profile_image = $imageName;
        }

        $user->save();

        return redirect()->route('profile.edit')->with('success', 'Data berhasil di update');
    }
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('/');
    }
    public function clientBalance($userId)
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
    public function client()
    {
        $user = Auth::user();
        $balance = $this->clientBalance($user->id);
        $balanceNominal = $balance;
        $balanceAmount = $balance;
        return view('client.dashboard', compact('balanceNominal', 'balanceAmount'));
    }
}
