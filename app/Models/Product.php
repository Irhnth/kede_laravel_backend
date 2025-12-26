<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $guarded = []; // Izinkan semua kolom diisi

    // INI YANG PENTING AGAR TIDAK ERROR 500
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}