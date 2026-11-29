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
        Schema::create('mobil_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mobil_id')
                  ->constrained('mobils')
                  ->cascadeOnDelete();
            $table->string('foto');
            $table->boolean('foto_utama')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mobil_images');
    }
};
