<?php
 
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Drop foreign key constraint on orders if it exists
        if (Schema::hasTable('orders')) {
            $foreignKeys = DB::select(
                "SELECT CONSTRAINT_NAME FROM information_schema.TABLE_CONSTRAINTS 
                 WHERE CONSTRAINT_SCHEMA = DATABASE() 
                 AND TABLE_NAME = 'orders' 
                 AND CONSTRAINT_NAME = 'orders_message_id_foreign'"
            );

            if (!empty($foreignKeys)) {
                Schema::table('orders', function (Blueprint $table) {
                    $table->dropForeign('orders_message_id_foreign');
                });
            }

            // Nullify message_id in orders table
            try {
                DB::table('orders')->update(['message_id' => null]);
            } catch (\Exception $e) {
                // Fail silently
            }
        }

        // 2. Drop tables in correct order to clear any failed intermediate state
        Schema::dropIfExists('whatsapp_messages');
        Schema::dropIfExists('messages');
        Schema::dropIfExists('conversations');
        Schema::dropIfExists('contacts');

        // 3. Recreate the original messages table
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('message');
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });

        // 4. Re-link orders.message_id to messages.id
        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->foreign('message_id')->references('id')->on('messages')->onDelete('set null');
            });
        }

        // 5. Create Contacts Table
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('phone');
            $table->string('label')->nullable();
            $table->timestamps();
        });

        // 6. Create Conversations Table
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('contact_id')->constrained()->cascadeOnDelete();
            $table->foreignId('device_id')->constrained('whatsapp_devices')->cascadeOnDelete();
            $table->text('last_message')->nullable();
            $table->timestamp('last_message_at')->nullable();
            $table->integer('unread_count')->default(0);
            $table->timestamps();
        });

        // 7. Create Whatsapp Messages Table
        Schema::create('whatsapp_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('contact_id')->constrained()->cascadeOnDelete();
            $table->foreignId('device_id')->constrained('whatsapp_devices')->cascadeOnDelete();
            $table->enum('direction', ['incoming', 'outgoing']);
            $table->text('message');
            $table->string('attachment_url')->nullable();
            $table->string('fonnte_message_id')->nullable();
            $table->string('fonnte_inbox_id')->nullable();
            $table->enum('status', ['pending', 'sent', 'failed', 'received'])->default('pending');
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('received_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('whatsapp_messages');
        Schema::dropIfExists('conversations');
        Schema::dropIfExists('contacts');
    }
};
