<?php
// app/Models/Payment.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'member_id',
        'package_id',
        'start_date',
        'end_date',
        'quota_remaining',
        'total_price',
        'amount_paid',
        'payment_status',
        'status',
        'carry_quota_used',
        'notes',
    ];

    protected $casts = [
        'start_date'       => 'date',
        'end_date'         => 'date',
        'total_price'      => 'decimal:2',
        'amount_paid'      => 'decimal:2',
        'carry_quota_used' => 'boolean',
    ];

    // Relasi
    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    // Helper
    public function remainingBill(): float
    {
        return (float) $this->total_price - (float) $this->amount_paid;
    }

    public function isFullyPaid(): bool
    {
        return $this->payment_status === 'paid';
    }

    public function isActive(): bool
    {
        return $this->status === 'active'
            && $this->end_date->gte(now()->toDateString())
            && $this->quota_remaining > 0;
    }

    public function syncPaymentStatus(): void
    {
        if ($this->amount_paid <= 0) {
            $this->payment_status = 'unpaid';
        } elseif ($this->amount_paid < $this->total_price) {
            $this->payment_status = 'partial';
        } else {
            $this->payment_status = 'paid';
        }
    }
}
