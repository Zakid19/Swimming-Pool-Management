<?php
// app/Services/AttendanceService.php

namespace App\Services;

use App\Models\Member;
use App\Models\Attendance;
use App\Models\Payment;
use Carbon\Carbon;

class AttendanceService
{
  /**
   * Validasi & simpan attendance.
   * Return array ['success' => bool, 'message' => string, 'data' => ?Attendance]
   */
  public function checkIn(string $identifier, string $method = 'member_code'): array
  {
    // 1. Cari member
    $member = Member::where('member_code', $identifier)->first();

    if (!$member) {
      return $this->fail('Member tidak ditemukan.');
    }

    // 2. Cek status member
    if (!$member->isActive()) {
      return $this->fail('Member tidak aktif.');
    }

    // 3. Cek payment aktif
    $payment = $member->activePayment()->first();

    if (!$payment) {
      return $this->fail('Tidak ada paket aktif atau quota habis.');
    }

    // Cek apakah ada payment expired by date yang belum di-update
    Payment::where('member_id', $member->id)
      ->where('status', 'active')
      ->where('end_date', '<', today())
      ->update(['status' => 'expired']);

    // 4. Cek sudah absen hari ini
    $today = Carbon::today()->toDateString();
    $alreadyCheckedIn = Attendance::where('member_id', $member->id)
      ->where('date', $today)
      ->exists();

    if ($alreadyCheckedIn) {
      return $this->fail('Member sudah absen hari ini.');
    }

    // 5. Simpan attendance & kurangi quota
    $attendance = Attendance::create([
      'member_id'    => $member->id,
      'payment_id'   => $payment->id,
      'date'         => $today,
      'checked_in_at' => now(),
      'method'       => $method,
    ]);

    $payment->decrement('quota_remaining');

    // 6. Cek apakah quota habis → update status payment
    $payment->refresh();
    if ($payment->quota_remaining <= 0) {
      $payment->update(['status' => 'expired']);
      $member->update(['status' => 'inactive']);
    }

    return [
      'success' => true,
      'message' => "Check-in berhasil! Sisa quota: {$payment->quota_remaining}",
      'data'    => $attendance->load('member', 'payment.package'),
    ];
  }

  private function fail(string $message): array
  {
    return ['success' => false, 'message' => $message, 'data' => null];
  }
}
