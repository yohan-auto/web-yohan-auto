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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')
          ->constrained('customers')
          ->restrictOnDelete();

    $table->foreignId('mobil_id')
          ->constrained('mobils')
          ->restrictOnDelete();

    $table->foreignId('processed_by')
          ->nullable()
          ->constrained('users')
          ->nullOnDelete();

    $table->date('tanggal_pemesanan');

    $table->enum('status', [
        'menunggu',
        'disetujui',
        'ditolak',
        'dibatalkan',
        'selesai'
    ])->default('menunggu');

    $table->text('catatan')->nullable();
    $table->timestamp('tanggal_diproses')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
