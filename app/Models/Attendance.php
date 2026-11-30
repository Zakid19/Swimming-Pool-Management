<?php
// app/Models/Attendance.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = [
        'member_id',
        'payment_id',
        'date',
        'checked_in_at',
        'method',
        'notes',
    ];

    protected $casts = [
        'date'          => 'date',
        'checked_in_at' => 'datetime',
    ];

    // Relasi
    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }
}
