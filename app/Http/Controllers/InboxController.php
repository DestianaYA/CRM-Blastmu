<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\Conversation;
use App\Models\WhatsappDevice;
use App\Models\WhatsappMessage;
use App\Services\FonnteService;
use Illuminate\Support\Facades\Auth;

class InboxController extends Controller
{
    protected FonnteService $fonnte;

    public function __construct(FonnteService $fonnte)
    {
        $this->middleware('auth');
        $this->fonnte = $fonnte;
    }

    /**
     * Display the inbox dashboard.
     */
    public function index()
    {
        $userId = Auth::id();
        $device = WhatsappDevice::where('user_id', $userId)->first();
        $hasDevice = !is_null($device);
        
        $conversations = [];
        if ($hasDevice) {
            $conversations = Conversation::where('user_id', $userId)
                ->where('device_id', $device->id)
                ->with('contact')
                ->orderBy('last_message_at', 'desc')
                ->get();
        }

        // Fetch contacts for the "Add New Chat" modal
        $contacts = Contact::where('user_id', $userId)->orderBy('name', 'asc')->get();

        return view('inbox', compact('hasDevice', 'device', 'conversations', 'contacts'));
    }

    /**
     * Display messages for a specific conversation (via AJAX).
     */
    public function show(Conversation $conversation)
    {
        if ($conversation->user_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        // Reset unread count since user has read it
        $conversation->update(['unread_count' => 0]);

        $messages = WhatsappMessage::where('conversation_id', $conversation->id)
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'conversation' => $conversation->load('contact'),
            'messages' => $messages
        ]);
    }

    /**
     * Send message to contact (outgoing direction).
     */
    public function sendMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
            'conversation_id' => 'nullable|integer',
            'contact_id' => 'nullable|integer',
            'phone' => 'nullable|string',
            'name' => 'nullable|string', // for new contact creation
        ]);

        $userId = Auth::id();
        $device = WhatsappDevice::where('user_id', $userId)->first();

        if (!$device) {
            return response()->json([
                'success' => false,
                'message' => 'Anda belum memiliki device WhatsApp. Silakan tambahkan device terlebih dahulu.'
            ], 422);
        }

        if (!$device->device_token) {
            return response()->json([
                'success' => false,
                'message' => 'Device WhatsApp Anda belum terhubung. Token Fonnte kosong.'
            ], 422);
        }

        $contact = null;

        if ($request->filled('conversation_id')) {
            $conversation = Conversation::where('user_id', $userId)->find($request->conversation_id);
            if ($conversation) {
                $contact = $conversation->contact;
            }
        }

        if (!$contact && $request->filled('contact_id')) {
            $contact = Contact::where('user_id', $userId)->find($request->contact_id);
            if (!$contact) {
                // Handle front-end sending conversation_id in place of contact_id
                $conversation = Conversation::where('user_id', $userId)->find($request->contact_id);
                if ($conversation) {
                    $contact = $conversation->contact;
                }
            }
        }

        if (!$contact && $request->filled('phone')) {
            // Normalize phone number
            $normalizedPhone = $this->normalizePhone($request->phone);

            // Check if contact already exists
            $contact = Contact::where('user_id', $userId)
                ->where('phone', $normalizedPhone)
                ->first();

            if (!$contact) {
                $contactName = $request->input('name') ?: 'New Contact (' . $normalizedPhone . ')';
                $contact = Contact::create([
                    'user_id' => $userId,
                    'name' => $contactName,
                    'phone' => $normalizedPhone,
                ]);
            }
        }

        if (!$contact) {
            return response()->json([
                'success' => false,
                'message' => 'Kontak tidak valid atau nomor telepon tidak diberikan.'
            ], 422);
        }

        // Create or get conversation
        $conversation = Conversation::firstOrCreate([
            'user_id' => $userId,
            'contact_id' => $contact->id,
            'device_id' => $device->id
        ]);

        // 1. Save message as Pending Outgoing in database
        $msg = WhatsappMessage::create([
            'conversation_id' => $conversation->id,
            'user_id' => $userId,
            'contact_id' => $contact->id,
            'device_id' => $device->id,
            'direction' => 'outgoing',
            'message' => $request->message,
            'attachment_url' => null,
            'status' => 'pending',
        ]);

        // 2. Dispatch to Fonnte API
        $result = $this->fonnte->sendMessage(
            $device->device_token, 
            $contact->phone, 
            $request->message, 
            '3', 
            null
        );

        // 3. Update status based on response
        $status = 'failed';
        $fonnteId = null;
        $sentAt = null;

        if (isset($result['status']) && $result['status'] === true) {
            $status = 'sent';
            $fonnteId = $result['id'][0] ?? ($result['id'] ?? null); // handle array or string id
            $sentAt = now();
        }

        $msg->update([
            'status' => $status,
            'fonnte_message_id' => $fonnteId,
            'sent_at' => $sentAt,
        ]);

        // 4. Update conversation info
        $conversation->update([
            'last_message' => $request->message,
            'last_message_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pesan terkirim.',
            'whatsapp_message' => $msg
        ]);
    }

    /**
     * Normalize phone numbers to the format 62...
     */
    private function normalizePhone(string $phone): string
    {
        $phone = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        } elseif (str_starts_with($phone, '8')) {
            $phone = '62' . $phone;
        }
        return $phone;
    }
}
