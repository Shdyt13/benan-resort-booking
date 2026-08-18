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
            
            // Foreign Key yang menyambung ke tabel rooms. 
            // 'constrained()' memastikan ID kamar harus benar-benar ada di tabel rooms.
            $table->foreignId('room_id')->constrained()->cascadeOnDelete();
            
            $table->string('customer_name');
            $table->string('customer_email');
            $table->string('customer_phone');
            
            $table->date('check_in'); // Tipe data tanggal
            $table->date('check_out');
            
            $table->integer('total_price');
            $table->enum('status', ['Pending', 'Confirmed', 'Cancelled', 'Completed'])->default('Pending');
            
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
