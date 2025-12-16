<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DonationItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'donation_id',
        'book_title',
        'author',
        'publisher',
        'quantity',
        'condition',
        'notes',
        'year',
    ];

    public function donation()
    {
        return $this->belongsTo(Donation::class);
    }
}
