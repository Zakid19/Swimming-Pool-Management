<?php
// app/Services/PaymentService.php

namespace App\Services;

use App\Models\Member;
use App\Models\Package;
use App\Models\Payment;
use Carbon\Carbon;

class PaymentService
{
    /**
     * Buat payment baru (pembelian paket).
     */
    public function createPayment(Member $member, Package $package, float $amountPaid, ?string $notes = null): Payment
    {
        $startDate = Carbon::today();
        $endDate   = $startDate->copy()->addDays($package->duration_days - 1);

        $payment = Payment::create([
            'member_id'       => $member->id,
            'package_id'      => $package->id,
            'start_date'      => $startDate,
            'end_date'        => $endDate,
            'quota_remaining' => $package->max_meetings,
            'total_price'     => $package->price,
            'amount_paid'     => $amountPaid,
            'payment_status'  => $this->resolvePaymentStatus($package->price, $amountPaid),
            'status'          => 'active',
            'notes'           => $notes,
        ]);

        // Aktifkan member
        $member->update(['status' => 'active']);

        return $payment;
    }

    /**
     * Tambah pembayaran (partial → lunas).
     */
    public function addPayment(Payment $payment, float $amount): Payment
    {
        $newAmountPaid = (float) $payment->amount_paid + $amount;

        // Tidak boleh melebihi total harga
        $newAmountPaid = min($newAmountPaid, (float) $payment->total_price);

        $payment->update([
            'amount_paid'    => $newAmountPaid,
            'payment_status' => $this->resolvePaymentStatus($payment->total_price, $newAmountPaid),
        ]);

        return $payment->fresh();
    }

    /**
     * Top-up quota (carry quota dari sisa paket lama).
     * Hanya bisa dilakukan 1x per payment.
     */
    public function carryQuota(Payment $oldPayment, Payment $newPayment): bool
    {
        if ($oldPayment->carry_quota_used) {
            return false;
        }

        if ($oldPayment->quota_remaining <= 0) {
            return false;
        }

        $carryAmount = $oldPayment->quota_remaining;

        $newPayment->increment('quota_remaining', $carryAmount);
        $oldPayment->update([
            'quota_remaining'  => 0,
            'carry_quota_used' => true,
            'status'           => 'expired',
        ]);

        return true;
    }

    private function resolvePaymentStatus(float $totalPrice, float $amountPaid): string
    {
        if ($amountPaid <= 0)              return 'unpaid';
        if ($amountPaid < $totalPrice)     return 'partial';
        return 'paid';
    }
}
