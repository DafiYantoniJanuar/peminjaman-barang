<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Borrowing extends Model
{
    use HasFactory;

    protected $fillable = [
        'borrower_name',
        'item_id',
        'amount', // Wajib ditambahkan
        'borrow_date',
        'return_date',
        'status',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}