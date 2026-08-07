<?php

namespace Tests\Feature;

use App\Models\Contact;
use App\Models\Conversation;
use App\Models\User;
use App\Models\WhatsappDevice;
use App\Models\WhatsappMessage;
use App\Services\FonnteService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;
use Mockery\MockInterface;

class WhatsappInboxTest extends TestCase
{
    use DatabaseTransactions;

    protected User $user;
    protected WhatsappDevice $device;

    protected function setUp(): void
    {
        parent::setUp();

        // Create a user with role and required fields
        $this->user = User::factory()->create([
            'role' => 'client',
            'phone_number' => '081234567890',
            'address' => 'Test Address',
        ]);

        // Create a WhatsApp device for the user
        $this->device = WhatsappDevice::create([
            'user_id' => $this->user->id,
            'name' => 'Test Device',
            'phone' => '6281234567890',
            'device_token' => 'test-token-123',
            'status' => 'connected',
            'is_active' => true,
        ]);
    }

    /**
     * Test unauthenticated redirect.
     */
    public function test_unauthenticated_user_cannot_access_contacts_and_inbox(): void
    {
        $this->get(route('contacts.index'))->assertRedirect(route('login'));
        $this->get(route('inbox.index'))->assertRedirect(route('login'));
    }

    /**
     * Test contact CRUD.
     */
    public function test_authenticated_user_can_crud_contacts(): void
    {
        $this->actingAs($this->user);

        // 1. Create Contact
        $response = $this->post(route('contacts.store'), [
            'name' => 'Budi Santoso',
            'phone' => '08999999999',
            'label' => 'VIP',
        ]);

        $response->assertRedirect(route('contacts.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('contacts', [
            'user_id' => $this->user->id,
            'name' => 'Budi Santoso',
            'phone' => '628999999999', // normalized
            'label' => 'VIP',
        ]);

        $contact = Contact::where('phone', '628999999999')->firstOrFail();

        // 2. Read Contacts list
        $response = $this->get(route('contacts.index'));
        $response->assertStatus(200);
        $response->assertSee('Budi Santoso');
        $response->assertSee('628999999999');

        // 3. Update Contact
        $response = $this->put(route('contacts.update', $contact->id), [
            'name' => 'Budi Santoso Updated',
            'phone' => '08999999999', // keep the same
            'label' => 'Regular',
        ]);

        $response->assertRedirect(route('contacts.index'));
        $this->assertDatabaseHas('contacts', [
            'id' => $contact->id,
            'name' => 'Budi Santoso Updated',
            'label' => 'Regular',
        ]);

        // 4. Delete Contact
        $response = $this->delete(route('contacts.destroy', $contact->id));
        $response->assertRedirect(route('contacts.index'));
        $this->assertDatabaseMissing('contacts', [
            'id' => $contact->id,
        ]);
    }

    /**
     * Test webhook inbound message.
     */
    public function test_webhook_receives_message_creates_contact_and_conversation(): void
    {
        $webhookData = [
            'device' => '6281234567890',
            'sender' => '08777777777',
            'message' => 'Halo Antigravity!',
            'name' => 'Inbound Sender',
            'inboxid' => 'fonnte-inbox-999',
        ];

        $response = $this->postJson(route('webhook.fonnte'), $webhookData);

        $response->assertStatus(200);
        $response->assertJsonPath('success', true);

        // Check if Contact is created automatically with clean phone
        $this->assertDatabaseHas('contacts', [
            'user_id' => $this->user->id,
            'name' => 'Inbound Sender',
            'phone' => '628777777777', // normalized
        ]);

        $contact = Contact::where('phone', '628777777777')->firstOrFail();

        // Check if Conversation is created/updated
        $this->assertDatabaseHas('conversations', [
            'user_id' => $this->user->id,
            'contact_id' => $contact->id,
            'device_id' => $this->device->id,
            'last_message' => 'Halo Antigravity!',
            'unread_count' => 1,
        ]);

        // Check if Message is saved
        $this->assertDatabaseHas('whatsapp_messages', [
            'contact_id' => $contact->id,
            'device_id' => $this->device->id,
            'direction' => 'incoming',
            'message' => 'Halo Antigravity!',
            'status' => 'received',
            'fonnte_inbox_id' => 'fonnte-inbox-999',
        ]);
    }

    /**
     * Test outgoing message send via Fonnte Service.
     */
    public function test_send_message_triggers_fonnte_service_and_saves_outgoing_message(): void
    {
        $this->actingAs($this->user);

        // Create contact first
        $contact = Contact::create([
            'user_id' => $this->user->id,
            'name' => 'Rian',
            'phone' => '628555555555',
        ]);

        // Mock FonnteService sendMessage
        $this->mock(FonnteService::class, function (MockInterface $mock) {
            $mock->shouldReceive('sendMessage')
                ->once()
                ->with('test-token-123', '628555555555', 'Pesan Test Antigravity', '3', null)
                ->andReturn([
                    'status' => true,
                    'id' => ['fonnte-msg-12345'],
                ]);
        });

        // Send via InboxController sendMessage
        $response = $this->postJson(route('inbox.send'), [
            'contact_id' => $contact->id,
            'message' => 'Pesan Test Antigravity',
        ]);

        $response->assertStatus(200);
        $response->assertJsonPath('success', true);

        // Check if message saved with status sent
        $this->assertDatabaseHas('whatsapp_messages', [
            'contact_id' => $contact->id,
            'device_id' => $this->device->id,
            'direction' => 'outgoing',
            'message' => 'Pesan Test Antigravity',
            'status' => 'sent',
            'fonnte_message_id' => 'fonnte-msg-12345',
        ]);

        // Check if conversation updated
        $this->assertDatabaseHas('conversations', [
            'user_id' => $this->user->id,
            'contact_id' => $contact->id,
            'last_message' => 'Pesan Test Antigravity',
        ]);
    }

    /**
     * Test agent.pesan view contains dynamic variables.
     */
    public function test_agent_pesan_view_contains_dynamic_data(): void
    {
        $agentUser = User::factory()->create([
            'role' => 'agent',
            'phone_number' => '081234567899',
            'address' => 'Agent Address',
        ]);

        $agentDevice = WhatsappDevice::create([
            'user_id' => $agentUser->id,
            'name' => 'Agent Device',
            'phone' => '6281234567899',
            'device_token' => 'agent-token-123',
            'status' => 'connected',
            'is_active' => true,
        ]);

        $this->actingAs($agentUser);

        $response = $this->get(route('agent.pesan'));
        $response->assertStatus(200);
        $response->assertViewHas('hasDevice', true);
        $response->assertViewHas('device');
        $response->assertViewHas('conversations');
        $response->assertViewHas('contacts');
    }

    /**
     * Test client.pesan view contains dynamic variables.
     */
    public function test_client_pesan_view_contains_dynamic_data(): void
    {
        $this->actingAs($this->user);

        $response = $this->get(route('pesan'));
        $response->assertStatus(200);
        $response->assertViewHas('hasDevice', true);
        $response->assertViewHas('device');
        $response->assertViewHas('conversations');
        $response->assertViewHas('contacts');
        $response->assertViewHas('balancenominal');
    }
}
