<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\Conversation;
use App\Models\WhatsappDevice;
use App\Models\WhatsappMessage;
use Illuminate\Support\Facades\Log;

class FonnteWebhookController extends Controller
{
    /**
     * Handle incoming webhook request from Fonnte API.
     */
    public function handle(Request $request)
    {
        Log::info('RAW Fonnte webhook payload', [
            'raw_body' => $request->getContent(),
            'all_input' => $request->all(),
            'content_type' => $request->header('Content-Type'),
        ]);

        // Extract webhook data
        $devicePhone = $request->input('device');
        $sender = $request->input('sender');
        $message = $request->input('message');
        $name = $request->input('name') ?: 'Unknown';
        $inboxId = $request->input('inboxid');
        $attachmentUrl = $request->input('url');

        Log::info('Fonnte Webhook Inbound Message received', [
            'device' => $devicePhone,
            'sender' => $sender,
            'message' => $message,
            'name' => $name,
            'inboxid' => $inboxId
        ]);

        if (!$devicePhone || !$sender) {
            Log::warning('Fonnte Webhook: Missing required data', [
                'device' => $devicePhone,
                'sender' => $sender
            ]);
            return response()->json(['success' => false, 'message' => 'Missing required data.'], 400);
        }

        // 1. Find device by phone (use likeness to handle international prefix mismatches)
        $cleanDevicePhone = preg_replace('/[^0-9]/', '', $devicePhone);
        Log::info('Device lookup attempt', ['clean_device_phone' => $cleanDevicePhone]);

        $device = WhatsappDevice::where('phone', $cleanDevicePhone)->first();
        if (!$device) {
            Log::info('Device not found by exact match, trying fallback with last 9 digits', [
                'last_9' => substr($cleanDevicePhone, -9)
            ]);
            $device = WhatsappDevice::where('phone', 'like', '%' . substr($cleanDevicePhone, -9))->first();
        }

        if (!$device) {
            Log::warning("Fonnte Webhook error: Device not found for number $devicePhone", [
                'clean_device_phone' => $cleanDevicePhone
            ]);
            return response()->json(['success' => false, 'message' => 'Device not registered.'], 404);
        }

        Log::info('Device found', [
            'device_id' => $device->id,
            'device_phone' => $device->phone,
            'user_id' => $device->user_id
        ]);

        $userId = $device->user_id;

        // 2. Normalize sender phone number to format 62...
        $cleanSenderPhone = preg_replace('/[^0-9]/', '', $sender);
        if (str_starts_with($cleanSenderPhone, '0')) {
            $normalizedSender = '62' . substr($cleanSenderPhone, 1);
        } elseif (str_starts_with($cleanSenderPhone, '8')) {
            $normalizedSender = '62' . $cleanSenderPhone;
        } else {
            $normalizedSender = $cleanSenderPhone;
        }

        Log::info('Sender normalized', [
            'original_sender' => $sender,
            'normalized_sender' => $normalizedSender
        ]);

        // 3. Find or automatically create Contact
        $contact = Contact::where('user_id', $userId)
            ->where('phone', $normalizedSender)
            ->first();

        if (!$contact) {
            Log::info('Contact not found, creating new contact', [
                'user_id' => $userId,
                'phone' => $normalizedSender,
                'name' => $name
            ]);
            try {
                $contact = Contact::create([
                    'user_id' => $userId,
                    'name' => $name,
                    'phone' => $normalizedSender,
                    'label' => 'Auto Created'
                ]);
                Log::info('Contact created successfully', ['contact_id' => $contact->id]);
            } catch (\Exception $e) {
                Log::error('Failed to create contact', [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
                return response()->json(['success' => false, 'message' => 'Failed to create contact.'], 500);
            }
        } else {
            Log::info('Existing contact found', ['contact_id' => $contact->id]);
        }

        // 4. Find or create Conversation
        Log::info('Looking up or creating conversation', [
            'user_id' => $userId,
            'contact_id' => $contact->id,
            'device_id' => $device->id
        ]);
        try {
            $conversation = Conversation::firstOrCreate([
                'user_id' => $userId,
                'contact_id' => $contact->id,
                'device_id' => $device->id
            ]);
            Log::info('Conversation resolved', [
                'conversation_id' => $conversation->id,
                'was_created' => $conversation->wasRecentlyCreated
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to find or create conversation', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json(['success' => false, 'message' => 'Failed to resolve conversation.'], 500);
        }

        // 5. Store message as incoming in database
        $msgContent = $message ?: ($attachmentUrl ? '[File Attachment]' : '');
        Log::info('Attempting to save WhatsApp message', [
            'conversation_id' => $conversation->id,
            'user_id' => $userId,
            'contact_id' => $contact->id,
            'device_id' => $device->id,
            'direction' => 'incoming',
            'message' => $msgContent,
            'attachment_url' => $attachmentUrl,
            'fonnte_inbox_id' => $inboxId,
        ]);

        try {
            $msg = WhatsappMessage::create([
                'conversation_id' => $conversation->id,
                'user_id' => $userId,
                'contact_id' => $contact->id,
                'device_id' => $device->id,
                'direction' => 'incoming',
                'message' => $msgContent,
                'attachment_url' => $attachmentUrl,
                'fonnte_inbox_id' => $inboxId,
                'status' => 'received',
                'received_at' => now(),
            ]);
            Log::info('WhatsApp message saved successfully', ['msg_id' => $msg->id]);
        } catch (\Exception $e) {
            Log::error('Failed to save WhatsApp message', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json(['success' => false, 'message' => 'Failed to save message.'], 500);
        }

        // 6. Update conversation state
        try {
            $conversation->update([
                'last_message' => $msgContent,
                'last_message_at' => now(),
                'unread_count' => $conversation->unread_count + 1
            ]);
            Log::info('Conversation updated successfully', [
                'conversation_id' => $conversation->id,
                'unread_count' => $conversation->unread_count
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update conversation', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }

        Log::info('Webhook processing completed successfully', [
            'whatsapp_message_id' => $msg->id,
            'conversation_id' => $conversation->id
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Webhook processed successfully.',
            'whatsapp_message_id' => $msg->id
        ]);
    }
}