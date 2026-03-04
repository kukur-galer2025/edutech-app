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
        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            // Relasi ke tabel events
            $table->foreignId('event_id')->constrained()->onDelete('cascade');
            
            $table->string('title'); // Judul materi
            $table->enum('type', ['file', 'video']); // Jenis: file atau video
            
            // Kolom untuk menyimpan path file (jika tipe file)
            $table->string('file_path')->nullable(); 
            
            // Kolom untuk menyimpan URL YouTube (jika tipe video)
            $table->string('link')->nullable(); 
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};