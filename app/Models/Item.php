<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;
    
    protected $guarded = []; // Mengizinkan semua kolom diisi

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }
}