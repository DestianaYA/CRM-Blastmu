<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('withdraws', function (Blueprint $table) {
            $table->id();

            // Relasi ke agent (users)
            $table->foreignId('agent_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Snapshot total komisi agent pada saat pengajuan withdraw dibuat
            $table->decimal('total_komisi', 15, 2)->default(0);

            // Jumlah yang diajukan / ditarik oleh agent
            $table->decimal('jumlah_withdraw', 15, 2)->default(0);

            // Sisa komisi setelah dikurangi jumlah_withdraw
            // (total_komisi - jumlah_withdraw), disimpan agar histori tidak berubah
            $table->decimal('sisa_komisi', 15, 2)->default(0);

            // Status pengajuan withdraw
            $table->enum('status', ['pending', 'approved', 'rejected'])
                ->default('pending');

            // Informasi tambahan (opsional, misal rekening tujuan / catatan admin)
            $table->string('bank_name')->nullable();
            $table->string('nomor_rekening')->nullable();
            $table->string('atas_nama')->nullable();
            $table->text('keterangan')->nullable();

            // Kapan disetujui/ditolak & oleh siapa
            $table->timestamp('processed_at')->nullable();
            $table->foreignId('processed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('withdraws');
    }
};
