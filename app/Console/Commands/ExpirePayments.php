<?php
// app/Console/Commands/ExpirePayments.php

namespace App\Console\Commands;

use App\Models\Member;
use App\Models\Payment;
use Illuminate\Console\Command;

class ExpirePayments extends Command
{
    protected $signature   = 'payments:expire';
    protected $description = 'Expire payments yang sudah melewati end_date';

    public function handle(): void
    {
        // Expire payments yang sudah lewat tanggal
        $expired = Payment::where('status', 'active')
            ->where('end_date', '<', today())
            ->get();

        foreach ($expired as $payment) {
            $payment->update(['status' => 'expired']);

            // Cek apakah member masih punya payment aktif lain
            $stillActive = Payment::where('member_id', $payment->member_id)
                ->where('status', 'active')
                ->exists();

            if (!$stillActive) {
                Member::where('id', $payment->member_id)
                    ->update(['status' => 'inactive']);
            }
        }

        $this->info("✓ {$expired->count()} payment di-expire.");
    }
}
