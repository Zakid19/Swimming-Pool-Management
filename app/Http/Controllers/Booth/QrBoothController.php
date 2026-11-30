<?php
// app/Http/Controllers/Booth/QrBoothController.php

namespace App\Http\Controllers\Booth;

use App\Http\Controllers\Controller;
use App\Services\AttendanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class QrBoothController extends Controller
{
    public function __construct(protected AttendanceService $attendanceService) {}

    // -------------------------------------------------------
    // INDEX — halaman utama booth (fullscreen)
    // -------------------------------------------------------
    public function index()
    {
        return view('booth.index');
    }

    // -------------------------------------------------------
    // CHECKIN — proses check-in dari booth
    // via AJAX (QR scan) atau form submit (manual input)
    // -------------------------------------------------------
    public function checkIn(Request $request)
    {
        $key = 'booth-checkin:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 30)) {
            return response()->json([
                'success' => false,
                'message' => 'Terlalu banyak percobaan. Tunggu sebentar.',
            ], 429);
        }
        RateLimiter::hit($key, 60);

        $request->validate([
            'member_code' => 'required|string',
        ]);

        $method = $request->input('method', 'member_code');

        $result = $this->attendanceService->checkIn(
            identifier: strtoupper(trim($request->member_code)),
            method: $method
        );

        // AJAX request → return JSON
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json($result);
        }

        // Form submit biasa
        return back()->with(
            $result['success'] ? 'success' : 'error',
            $result['message']
        );
    }

    // -------------------------------------------------------
    // STATUS — cek status member via AJAX (live lookup)
    // -------------------------------------------------------
    public function status(Request $request)
    {
        $request->validate(['member_code' => 'required|string']);

        $member = \App\Models\Member::where(
            'member_code',
            strtoupper(trim($request->member_code))
        )->first();

        if (!$member) {
            return response()->json([
                'found'   => false,
                'message' => 'Member tidak ditemukan.',
            ]);
        }

        $payment = $member->activePayment()->first();

        return response()->json([
            'found'           => true,
            'name'            => $member->name,
            'member_code'     => $member->member_code,
            'status'          => $member->status,
            'has_payment'     => (bool) $payment,
            'quota_remaining' => $payment?->quota_remaining ?? 0,
            'end_date'        => $payment?->end_date?->format('d M Y') ?? null,
            'package_name'    => $payment?->package?->name ?? null,
        ]);
    }
}
