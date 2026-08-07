<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Midtrans\Snap;
use App\Models\User;
use App\Models\TopUp;
use App\Models\Balance;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TopUpController extends Controller
{
    public function __construct()
    {
        // Initialize Midtrans Configuration
        \Midtrans\Config::$serverKey = config('midtrans.server_key');
        \Midtrans\Config::$isProduction = config('midtrans.is_production');
        \Midtrans\Config::$isSanitized = config('midtrans.is_sanitized');
        \Midtrans\Config::$is3ds = config('midtrans.is_3ds');
    }

    public function create()
    {
        return view('client.dashboard');
    }

    public function creates()
    {
        return view('agent.dashboard');
    }
    
    public function indexAgent()
    {
        self::checkAndUpdatePendingTopUps();

        $topups = TopUp::where('user_id', Auth::id())
                    ->latest()
                    ->get();

        return view('agent.topup', compact('topups'));
    }

    public function indexClient()
    {
        self::checkAndUpdatePendingTopUps();

        $topups = TopUp::where('user_id', Auth::id())
                    ->latest()
                    ->get();

        return view('client.topup', compact('topups'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nominal' => 'required|numeric|min:10000', // Minimum 10k IDR for Midtrans
        ]);

        $topup = TopUp::create([
            'user_id' => auth()->id(),
            'nominal' => $request->nominal,
            'status' => 'pending',
        ]);

        $params = [
            'transaction_details' => [
                'order_id' => 'TOPUP-' . $topup->id . '-' . $topup->created_at->timestamp,
                'gross_amount' => (int)$request->nominal,
            ],
            'customer_details' => [
                'first_name' => auth()->user()->name,
                'email' => auth()->user()->email,
            ],
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
            
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'snap_token' => $snapToken,
                    'nominal' => $request->nominal,
                    'message' => 'Top-up pending, silakan selesaikan pembayaran Anda.'
                ]);
            }

            return redirect()->back()->with([
                'snap_token' => $snapToken,
                'nominal' => $request->nominal,
                'success' => 'Top-up pending, silakan selesaikan pembayaran Anda.'
            ]);
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Midtrans Error: ' . $e->getMessage()
                ], 422);
            }

            return redirect()->back()->withErrors(['nominal' => 'Midtrans Error: ' . $e->getMessage()]);
        }
    }

    public static function checkAndUpdatePendingTopUps($userId = null)
    {
        if (!$userId) {
            $userId = Auth::id();
        }
        if (!$userId) {
            return;
        }

        // Initialize Midtrans Configuration if not already done
        \Midtrans\Config::$serverKey = config('midtrans.server_key');
        \Midtrans\Config::$isProduction = config('midtrans.is_production');
        \Midtrans\Config::$isSanitized = config('midtrans.is_sanitized');
        \Midtrans\Config::$is3ds = config('midtrans.is_3ds');

        // Fetch pending top-ups for this user
        $pendingTopups = TopUp::where('user_id', $userId)
            ->where('status', 'pending')
            ->latest()
            ->limit(10)
            ->get();

        foreach ($pendingTopups as $topup) {
            try {
                $orderId = 'TOPUP-' . $topup->id . '-' . $topup->created_at->timestamp;
                $status = \Midtrans\Transaction::status($orderId);

                if (isset($status->transaction_status)) {
                    $transactionStatus = $status->transaction_status;
                    if ($transactionStatus == 'capture' || $transactionStatus == 'settlement') {
                        // Use transaction + lock to prevent race condition double-credit
                        DB::transaction(function () use ($topup) {
                            $locked = TopUp::where('id', $topup->id)
                                ->where('status', '!=', 'success')
                                ->lockForUpdate()
                                ->first();

                            if ($locked) {
                                $locked->status = 'success';
                                $locked->save();

                                // Atomic increment — avoids double-credit
                                $affected = Balance::where('user_id', $locked->user_id)
                                    ->increment('nominal', $locked->nominal);

                                if (!$affected) {
                                    Balance::create([
                                        'user_id' => $locked->user_id,
                                        'nominal' => $locked->nominal,
                                    ]);
                                }
                            }
                        });
                    } else if ($transactionStatus == 'deny' || $transactionStatus == 'expire' || $transactionStatus == 'cancel') {
                        $topup->status = 'failed';
                        $topup->save();
                    }
                }
            } catch (\Exception $e) {
                // Ignore exception if transaction not found/initiated yet
            }
        }
    }

    /**
     * Called directly from the Snap onSuccess JS callback.
     * Atomically marks the topup as success and credits the balance.
     * Using DB lock prevents double-credit if polling also runs concurrently.
     */
    public function confirmSuccess(Request $request)
    {
        $request->validate([
            'order_id' => 'required|string',
        ]);

        $parts = explode('-', $request->order_id);
        if (count($parts) < 2 || $parts[0] !== 'TOPUP') {
            return response()->json(['success' => false, 'message' => 'Invalid order_id'], 422);
        }

        $topupId = $parts[1];

        try {
            DB::transaction(function () use ($topupId) {
                // Lock this topup row to prevent concurrent updates
                $topup = TopUp::where('id', $topupId)
                    ->where('user_id', Auth::id())
                    ->where('status', '!=', 'success')
                    ->lockForUpdate()
                    ->first();

                if ($topup) {
                    $topup->status = 'success';
                    $topup->save();

                    // Atomic balance increment — if row exists, increment; else insert
                    $affected = Balance::where('user_id', $topup->user_id)
                        ->increment('nominal', $topup->nominal);

                    if (!$affected) {
                        Balance::create([
                            'user_id' => $topup->user_id,
                            'nominal' => $topup->nominal,
                        ]);
                    }
                }
            });

            // Return fresh balance
            $nominal = Balance::where('user_id', Auth::id())->value('nominal') ?? 0;

            return response()->json([
                'success'           => true,
                'balance'           => $nominal,
                'formatted_balance' => number_format($nominal, 0, ',', '.'),
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function handleNotification(Request $request)
    {
        try {
            $notification = new \Midtrans\Notification();
            $transaction = $notification->transaction_status;
            $orderId = $notification->order_id;

            $parts = explode('-', $orderId);
            if (count($parts) >= 2 && $parts[0] === 'TOPUP') {
                $topupId = $parts[1];

                if ($transaction == 'capture' || $transaction == 'settlement') {
                    DB::transaction(function () use ($topupId) {
                        $topup = TopUp::where('id', $topupId)
                            ->where('status', '!=', 'success')
                            ->lockForUpdate()
                            ->first();

                        if ($topup) {
                            $topup->status = 'success';
                            $topup->save();

                            $affected = Balance::where('user_id', $topup->user_id)
                                ->increment('nominal', $topup->nominal);

                            if (!$affected) {
                                Balance::create([
                                    'user_id' => $topup->user_id,
                                    'nominal' => $topup->nominal,
                                ]);
                            }
                        }
                    });
                } else if ($transaction == 'pending') {
                    TopUp::where('id', $topupId)->where('status', 'pending')->update(['status' => 'pending']);
                } else if ($transaction == 'deny' || $transaction == 'expire' || $transaction == 'cancel') {
                    TopUp::where('id', $topupId)->where('status', '!=', 'success')->update(['status' => 'failed']);
                }
            }
            return response()->json(['message' => 'Notification handled successfully']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getBalance()
    {
        try {
            self::checkAndUpdatePendingTopUps();
            $balance = Auth::user()->balance?->nominal ?? 0;
            return response()->json([
                'success' => true,
                'balance' => $balance,
                'formatted_balance' => number_format($balance, 0, ',', '.')
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}