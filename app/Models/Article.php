<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'image',
        'content',
        'read_time',
        'is_published',
    ];

    // Menggunakan 'slug' untuk URL alih-alih 'id'
    public function getRouteKeyName()
    {
        return 'slug';
    }

    // Helper untuk menampilkan gambar
    public function getImageUrlAttribute()
    {
        return $this->image ? asset('storage/' . $this->image) : asset('img/default-article.png');
    }
}