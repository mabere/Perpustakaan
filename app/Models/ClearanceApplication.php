<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Carbon\Carbon;

class ClearanceApplication extends Model
{
    /** @use HasFactory<\Database\Factories\ClearancApplicationFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'student_name',
        'student_nim',
        'program_study',
        'status',
        'submitted_at',
        'staff_id',
        'staff_note',
        'head_id',
        'head_note',
        'pdf_path',
        'qr_code_value',
        'approved_at',
        'serial_number',
        'clearance_number'
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'approved_at' => 'datetime',
        'reviewed_at' => 'datetime',
    ];

    protected function submittedAtFormatted(): Attribute
    {
        // Atur Locale ke 'id' sebelum formatting
        Carbon::setLocale('id');

        return Attribute::make(
            get: fn ($value) => $value ? Carbon::parse($value)->translatedFormat('d F Y') : null,
        );
    }

    public function user()
    { 
        return $this->belongsTo(User::class); 
    }
    public function staff()
    {
        return $this->belongsTo(User::class, 'staff_id');
    }
    public function head()
    {
        return $this->belongsTo(User::class, 'head_id');
    }
    public function documents(){ return $this->hasMany(ApplicationDocument::class); }
}
