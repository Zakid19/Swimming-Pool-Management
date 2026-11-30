<?php
// database/seeders/PaymentSeeder.php

namespace Database\Seeders;

use App\Models\Member;
use App\Models\Package;
use App\Models\Payment;
use App\Services\PaymentService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    public function run(): void
    {
        $service  = new PaymentService();
        $members  = Member::all();
        $packages = Package::all();

        if ($members->isEmpty() || $packages->isEmpty()) {
            $this->command->warn('Jalankan MemberSeeder & PackageSeeder dulu.');
            return;
        }

        foreach ($members as $index => $member) {
            $package = $packages->random();

            // Variasi: 70% lunas, 20% partial, 10% unpaid
            $amountPaid = match (true) {
                $index % 10 === 9 => 0,
                $index % 10 >= 8  => round($package->price * 0.5),
                default           => $package->price,
            };

            $payment = $service->createPayment(
                member: $member,
                package: $package,
                amountPaid: (float) $amountPaid,
                notes: 'Seeder data'
            );

            // Beberapa member punya history payment lama (expired)
            if ($index % 3 === 0) {
                $this->createOldPayment($member, $packages->random());
            }
        }
    }

    private function createOldPayment(Member $member, Package $package): void
    {
        $startDate = Carbon::now()->subDays(60);

        Payment::create([
            'member_id'       => $member->id,
            'package_id'      => $package->id,
            'start_date'      => $startDate,
            'end_date'        => $startDate->copy()->addDays($package->duration_days - 1),
            'quota_remaining' => 0,
            'total_price'     => $package->price,
            'amount_paid'     => $package->price,
            'payment_status'  => 'paid',
            'status'          => 'expired',
            'carry_quota_used' => false,
            'notes'           => 'Paket lama (seeder)',
        ]);
    }
}
