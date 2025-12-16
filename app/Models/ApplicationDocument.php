<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicationDocument extends Model
{
    /** @use HasFactory<\Database\Factories\ApplicationDocumentFactory> */
    use HasFactory;

    protected $fillable = ['clearance_application_id','doc_type','filename','disk_path','mime','size'];

    protected $casts = [
        'submitted_at' => 'datetime',
        'approved_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function application(){ return $this->belongsTo(ClearanceApplication::class); }

    
}
