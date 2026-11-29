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
        Schema::create('mobils', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brand_id')
                ->constrained('brands')
                ->restrictOnDelete();

            $table->string('nama_mobil');
            $table->year('tahun');
            $table->decimal('harga', 15, 2);
            $table->string('transmisi');
            $table->string('jenis_bahan_bakar');
            $table->integer('kilometer')->nullable();
            $table->string('warna')->nullable();
            $table->text('deskripsi')->nullable();

            $table->enum('status', [
                        'tersedia',
                        'dipesan',
                        'terjual'
                ])->default('tersedia');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mobils');
    }
};
