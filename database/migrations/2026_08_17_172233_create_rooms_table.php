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
            $table->id(); // Membuat kolom 'id' sebagai Primary Key
            $table->string('name'); // Kolom teks pendek
            $table->text('description')->nullable(); // Kolom teks panjang, boleh kosong (nullable)
            $table->integer('price'); // Harga per malam
            $table->integer('capacity'); // Kapasitas maksimal orang
            $table->timestamps(); // Otomatis membuat kolom 'created_at' dan 'updated_at'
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
