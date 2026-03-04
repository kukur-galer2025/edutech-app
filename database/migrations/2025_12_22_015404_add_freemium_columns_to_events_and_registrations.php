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
        // 1. Tambah kolom harga premium di tabel 'events'
        Schema::table('events', function (Blueprint $table) {
            // Disimpan setelah kolom 'price', boleh null (jika event tidak punya paket premium)
            if (!Schema::hasColumn('events', 'premium_price')) {
                $table->integer('premium_price')->nullable()->after('price'); 
            }
        });

        // 2. Tambah kolom jenis tiket di tabel 'registrations'
        Schema::table('registrations', function (Blueprint $table) {
            if (!Schema::hasColumn('registrations', 'tier')) {
                // --- UPDATE PENTING DISINI ---
                // Mengubah ENUM menjadi ['free', 'premium'] agar konsisten dengan input View.
                // Defaultnya 'free' (bukan lagi 'basic').
                $table->enum('tier', ['free', 'premium'])
                      ->default('free')
                      ->after('status'); 
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn('premium_price');
        });

        Schema::table('registrations', function (Blueprint $table) {
            $table->dropColumn('tier');
        });
    }
};