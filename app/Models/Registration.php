<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    use HasFactory;

    /**
     * Kolom yang boleh diisi secara massal (Mass Assignment).
     */
    protected $fillable = [
        'user_id',
        'event_id',
        'tier',
        'total_amount', // <--- PENTING: Wajib ada agar harga tersimpan
        'payment_proof',
        'status',
        'name',
        'email',
    ];

    /**
     * Relasi: Pendaftaran milik satu User.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi: Pendaftaran milik satu Event.
     */
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    // Helper methods
    public static function isUserConfirmed($userId, $eventId)
    {
        return self::where('user_id', $userId)
            ->where('event_id', $eventId)
            ->where('status', 'verified')
            ->exists();
    }

    public static function getUserRegistration($userId, $eventId)
    {
        return self::where('user_id', $userId)
            ->where('event_id', $eventId)
            ->first();
    }
}