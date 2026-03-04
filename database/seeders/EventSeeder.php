<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;
use Carbon\Carbon;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        // Event 1: Workshop Gratis (Basic) / Premium Murah
        Event::create([
            'title' => 'Workshop Laravel 11: From Zero to Hero',
            'description' => 'Pelajari fitur terbaru Laravel 11 bersama para expert. Materi mencakup Routing, Controller, dan Eloquent ORM.',
            'speaker' => 'Taylor Otwell',
            'venue' => 'Zoom Meeting',
            'start_time' => Carbon::now()->addDays(7)->setHour(9)->setMinute(0),
            'end_time' => Carbon::now()->addDays(7)->setHour(12)->setMinute(0),
            'quota' => 100,
            'price' => 0, // Gratis untuk Basic
            'premium_price' => 50000, // Rp 50.000 untuk Premium (Sertifikat + Rekaman)
            'image' => null, // Biarkan null atau isi path gambar dummy
        ]);

        // Event 2: Bootcamp Berbayar Mahal
        Event::create([
            'title' => 'Fullstack Javascript Bootcamp 2025',
            'description' => 'Kuasai React, Node.js, dan Next.js dalam 3 hari intensif coding.',
            'speaker' => 'Sandhika Galih',
            'venue' => 'Hotel Ciputra, Jakarta',
            'start_time' => Carbon::now()->addDays(14)->setHour(8)->setMinute(0),
            'end_time' => Carbon::now()->addDays(16)->setHour(17)->setMinute(0),
            'quota' => 50,
            'price' => 1500000, 
            'premium_price' => 2500000, 
            'image' => null,
        ]);

        // Event 3: Webinar Cyber Security
        Event::create([
            'title' => 'Cyber Security Awareness for Beginners',
            'description' => 'Bagaimana mengamankan aplikasi web Anda dari serangan SQL Injection dan XSS.',
            'speaker' => 'Onno W. Purbo',
            'venue' => 'Google Meet',
            'start_time' => Carbon::now()->addDays(3)->setHour(19)->setMinute(0),
            'end_time' => Carbon::now()->addDays(3)->setHour(21)->setMinute(0),
            'quota' => 200,
            'price' => 25000,
            'premium_price' => 75000,
            'image' => null,
        ]);
    }
}