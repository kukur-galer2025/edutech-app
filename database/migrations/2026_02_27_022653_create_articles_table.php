<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique(); // Untuk URL SEO friendly (cth: /artikel/belajar-laravel-11)
            $table->string('category')->default('Umum'); // Kategori artikel
            $table->string('image')->nullable(); // Thumbnail artikel
            $table->longText('content'); // Isi artikel lengkap
            $table->integer('read_time')->default(5); // Estimasi waktu baca (menit)
            $table->boolean('is_published')->default(true); // Status rilis atau draft
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('articles');
    }
};