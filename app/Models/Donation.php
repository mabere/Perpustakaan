<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    protected $guarded = ['id'
        // 'penyumbang',
        // 'instansi',
        // 'keterangan',
        // 'alamat',
    ];

    protected $casts = [
        'created_at' => 'datetime'
    ];

    public function items()
    {
        return $this->hasMany(DonationItem::class);
    }

}
