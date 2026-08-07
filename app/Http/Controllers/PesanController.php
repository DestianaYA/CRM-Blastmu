<?php

namespace App\Http\Controllers;

use App\Http\Controllers;
use App\Models\TopUp;
use App\Models\Balance;
use Illuminate\Http\Request;
use Illuminate\Support\Number;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
 
class PesanController extends Controller
{
    public function forBalance($userId)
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
    public function tampilan()
    {
        $user = Auth::user();
        $balance = $this->forBalance($user->id);
        $balanceNominal = ($balance);
        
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
            'balancenominal' => $balanceNominal,
            'hasDevice' => $hasDevice,
            'device' => $device,
            'conversations' => $conversations,
            'contacts' => $contacts
        ]);
    }
    public function show()
    {
        $user = Auth::user();
        $balance = $this->forBalance($user->id);
        $balanceNominal =($balance);
        return view('agent.pesan', ['balanceNominal' => $balanceNominal]);
    }
    }