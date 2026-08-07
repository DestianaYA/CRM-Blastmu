<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MidtransWebhookController extends Controller
{
    public function handlePayoutNotification(Request $request)
    {
        Log::info('Midtrans Payout Notification', $request->all());

        return response()->json(['status' => 'ok']);
    }
}