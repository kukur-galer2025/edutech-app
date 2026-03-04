<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 
        'description', 
        // 'speaker', // <-- SUDAH DIHAPUS
        'venue', 
        'start_time', 
        'end_time', 
        'quota', 
        'price',          // Harga Tiket General
        'premium_price',  // Harga Tiket Premium
        'image',
        'certificate_link' // Link GDrive untuk E-Sertifikat
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time'   => 'datetime',
        // 'speaker' => 'array', // <-- SUDAH DIHAPUS
    ];

    // [BARU] Relasi ke Pembicara (One-to-Many)
    public function speakers()
    {
        return $this->hasMany(Speaker::class);
    }

    // Relasi Many-to-Many ke Bank Account
    public function banks()
    {
        return $this->belongsToMany(BankAccount::class, 'bank_account_event')->withTimestamps();
    }

    // Relasi ke Pendaftaran
    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    // Relasi ke Materi
    public function materials()
    {
        return $this->hasMany(Material::class);
    }

    // Accessors
    public function getRemainingQuotaAttribute()
    {
        $booked = $this->registrations()->count();
        return max(0, $this->quota - $booked);
    }

    public function isFull()
    {
        return $this->remaining_quota <= 0;
    }

    public function getImageUrlAttribute()
    {
        return $this->image ? asset('storage/' . $this->image) : asset('img/default-poster.png');
    }

    // Scopes
    public function scopeUpcoming($query)
    {
        return $query->where('start_time', '>=', now())->orderBy('start_time', 'asc');
    }
}