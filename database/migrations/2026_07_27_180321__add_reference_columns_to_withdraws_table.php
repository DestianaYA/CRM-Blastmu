<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('withdraws', function (Blueprint $table) {
            // Nomor referensi dari Midtrans Payout (buat rekonsiliasi & pengecekan webhook)
            if (!Schema::hasColumn('withdraws', 'reference_no')) {
                $table->string('reference_no')->nullable()->after('jumlah_withdraw');
            }

            // Simpan raw response dari Midtrans untuk audit / debugging
            if (!Schema::hasColumn('withdraws', 'response_payload')) {
                $table->json('response_payload')->nullable()->after('reference_no');
            }

            // Tandai apakah ini transaksi simulasi (sandbox, akun payout belum aktif)
            if (!Schema::hasColumn('withdraws', 'is_simulated')) {
                $table->boolean('is_simulated')->default(false)->after('response_payload');
            }
        });

        // Perluas enum status: pending (baru dibuat) -> processing (sudah dikirim ke Midtrans,
        // menunggu webhook) -> approved/failed/rejected (final)
        DB::statement("ALTER TABLE withdraws MODIFY COLUMN status ENUM('pending','processing','approved','rejected','failed') NOT NULL DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('withdraws', function (Blueprint $table) {
            $table->dropColumn(['reference_no', 'response_payload', 'is_simulated']);
        });

        DB::statement("ALTER TABLE withdraws MODIFY COLUMN status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending'");
    }
};
