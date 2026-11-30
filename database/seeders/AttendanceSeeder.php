<?php
// database/seeders/AttendanceSeeder.php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        $activePayments = Payment::where('status', 'active')
            ->with('member')
            ->get();

        if ($activePayments->isEmpty()) {
            $this->command->warn('Tidak ada payment aktif. Jalankan PaymentSeeder dulu.');
            return;
        }

        foreach ($activePayments as $payment) {
            // Random 3–8 kehadiran per member, 30 hari terakhir
            $totalSesi = rand(3, min(8, $payment->quota_remaining));

            $usedDates = [];

            for ($i = 0; $i < $totalSesi; $i++) {
                // Ambil tanggal random yang belum dipakai
                $attempts = 0;
                do {
                    $date = Carbon::now()
                        ->subDays(rand(1, 29))
                        ->toDateString();
                    $attempts++;
                } while (in_array($date, $usedDates) && $attempts < 50);

                if (in_array($date, $usedDates)) continue;

                $usedDates[] = $date;

                Attendance::create([
                    'member_id'     => $payment->member_id,
                    'payment_id'    => $payment->id,
                    'date'          => $date,
                    'checked_in_at' => Carbon::parse($date)->setTime(rand(6, 9), rand(0, 59)),
                    'method'        => rand(0, 1) ? 'qr_code' : 'member_code',
                ]);

                // Kurangi quota
                $payment->decrement('quota_remaining');
            }
        }
    }
}
