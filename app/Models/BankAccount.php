<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BankAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'bank_name',
        'account_number',
        'account_holder',
        'logo',
        'is_active',
    ];

    public function events()
    {
        return $this->belongsToMany(Event::class, 'bank_account_event')->withTimestamps();
    }
}