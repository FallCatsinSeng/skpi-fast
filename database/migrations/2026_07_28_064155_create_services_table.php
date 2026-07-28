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
        Schema::create('services', function (Blueprint $table) {
            $table->id(); // Membuat kolom 'id' sebagai Primary Key
            
            // Kolom nama_layanan (maksimal 100 karakter)
            $table->string('nama_layanan', 100);
            
            // Kolom deskripsi (teks panjang)
            $table->text('deskripsi');
            
            // Kolom harga_mulai (berupa angka)
            $table->integer('harga_mulai');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
