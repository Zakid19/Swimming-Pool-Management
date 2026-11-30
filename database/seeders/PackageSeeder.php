<?php
// database/seeders/PackageSeeder.php

namespace Database\Seeders;

use App\Models\Package;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            [
                'name'          => 'Paket Bronze 4x',
                'max_meetings'  => 4,
                'duration_days' => 30,
                'price'         => 150000,
                'is_active'     => true,
            ],
            [
                'name'          => 'Paket Silver 8x',
                'max_meetings'  => 8,
                'duration_days' => 30,
                'price'         => 280000,
                'is_active'     => true,
            ],
            [
                'name'          => 'Paket Gold 12x',
                'max_meetings'  => 12,
                'duration_days' => 30,
                'price'         => 390000,
                'is_active'     => true,
            ],
            [
                'name'          => 'Paket Unlimited',
                'max_meetings'  => 99,
                'duration_days' => 30,
                'price'         => 600000,
                'is_active'     => true,
            ],
        ];

        foreach ($packages as $package) {
            Package::create($package);
        }
    }
}
