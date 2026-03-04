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
        Schema::create('bank_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('bank_name');      // Contoh: Bank BRI, BCA, Mandiri
            $table->string('account_number'); // Menggunakan string agar angka 0 di depan tidak hilang
            $table->string('account_holder'); // Atas Nama (misal: PT Edutech)
            $table->string('logo')->nullable(); // Path untuk logo bank (Boleh kosong)
            $table->boolean('is_active')->default(true); // Status aktif/non-aktif
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bank_accounts');
    }
};