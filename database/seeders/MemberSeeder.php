<?php
// database/seeders/MemberSeeder.php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            ['name' => 'Budi Santoso',    'phone' => '081234567890', 'email' => 'budi@email.com'],
            ['name' => 'Siti Rahayu',     'phone' => '082345678901', 'email' => 'siti@email.com'],
            ['name' => 'Ahmad Fauzi',     'phone' => '083456789012', 'email' => 'ahmad@email.com'],
            ['name' => 'Dewi Lestari',    'phone' => '084567890123', 'email' => 'dewi@email.com'],
            ['name' => 'Rudi Hermawan',   'phone' => '085678901234', 'email' => 'rudi@email.com'],
            ['name' => 'Rina Wulandari',  'phone' => '086789012345', 'email' => 'rina@email.com'],
            ['name' => 'Eko Prasetyo',    'phone' => '087890123456', 'email' => 'eko@email.com'],
            ['name' => 'Maya Sari',       'phone' => '088901234567', 'email' => 'maya@email.com'],
            ['name' => 'Hendra Gunawan',  'phone' => '089012345678', 'email' => 'hendra@email.com'],
            ['name' => 'Fitri Handayani', 'phone' => '081122334455', 'email' => 'fitri@email.com'],
        ];

        foreach ($members as $data) {
            Member::create([
                'member_code' => $this->generateCode(),
                'name'        => $data['name'],
                'phone'       => $data['phone'],
                'email'       => $data['email'],
                'status'      => 'inactive',
            ]);
        }
    }

    private function generateCode(): string
    {
        do {
            $code = 'SPM-' . strtoupper(Str::random(6));
        } while (Member::where('member_code', $code)->exists());

        return $code;
    }
}
