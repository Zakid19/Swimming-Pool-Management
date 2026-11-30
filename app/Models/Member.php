<?php
// app/Models/Member.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = [
        'member_code',
        'name',
        'phone',
        'email',
        'status',
    ];

    // Relasi
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function activePayment()
    {
        return $this->hasOne(Payment::class)
            ->where('status', 'active')
            ->where('end_date', '>=', now()->toDateString())
            ->where('quota_remaining', '>', 0)
            ->orderByDesc('created_at');
    }

    // Helper
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function hasActivePayment(): bool
    {
        return $this->activePayment()->exists();
    }
}
