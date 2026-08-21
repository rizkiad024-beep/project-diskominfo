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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            // Kode unik tiket, misal: TKT-12345
            $table->string('ticket_number')->unique(); 
            
            // Relasi ke tabel users (Siapa yang buat tiket)
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            
            // Relasi ke tabel categories (Masuk departemen mana)
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            
            $table->string('subject');
            $table->text('description');
            
            // Status dan Prioritas tiket
            $table->string('status')->default('open'); // open, in_progress, resolved, closed
            $table->string('priority')->default('medium'); // low, medium, high
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
