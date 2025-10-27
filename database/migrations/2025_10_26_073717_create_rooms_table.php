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
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama ruangan
            $table->text('address')->nullable(); // Alamat detail, opsional
            $table->string('maps_url')->nullable(); // Link Google Maps

            // Foreign Key yang menghubungkan ke tabel categories
            $table->foreignId('category_id')
                ->constrained('categories') // Mengacu ke id di tabel categories
                ->onDelete('cascade'); // Jika kategori dihapus, ruangannya juga ikut dihapus
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
