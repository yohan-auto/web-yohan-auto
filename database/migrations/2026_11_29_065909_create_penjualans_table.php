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
        Schema::create('penjualans', function (Blueprint $table) {
        $table->id();
        $table->foreignId('customer_id')
          ->constrained('customers')
          ->restrictOnDelete();

        $table->foreignId('mobil_id')
          ->unique()
          ->constrained('mobils')
          ->restrictOnDelete();

        $table->foreignId('booking_id')
          ->nullable()
          ->constrained('bookings')
          ->nullOnDelete();

        $table->foreignId('recorded_by')
          ->nullable()
          ->constrained('users')
          ->nullOnDelete();

        $table->string('nomor_faktur')->unique();
        $table->date('tanggal_penjualan');
        $table->decimal('total_harga', 15, 2);

        $table->enum('metode_pembayaran', [
        'tunai',
        'cicilan'
            ]);

        $table->enum('status', [
        'menunggu',
        'lunas',
        'dibatalkan'
    ])->default('menunggu');

    $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penjualans');
    }
};
