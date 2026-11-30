<?php
// app/Http/Controllers/Admin/AttendanceController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Member;
use App\Services\AttendanceService;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function __construct(protected AttendanceService $attendanceService) {}

    // -------------------------------------------------------
    // INDEX — monitoring semua kehadiran
    // -------------------------------------------------------
    public function index(Request $request)
    {
        $query = Attendance::with(['member', 'payment.package'])->latest('date');

        // Filter tanggal
        if ($request->filled('date')) {
            $query->whereDate('date', $request->date);
        } else {
            // Default: hari ini
            $query->whereDate('date', today());
        }

        // Filter member
        if ($request->filled('search')) {
            $query->whereHas('member', function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                    ->orWhere('member_code', 'like', "%{$request->search}%");
            });
        }

        // Filter method
        if ($request->filled('method')) {
            $query->where('method', $request->method);
        }

        $attendances = $query->paginate(20)->withQueryString();

        // Summary hari ini
        $todayCount  = Attendance::whereDate('date', today())->count();
        $monthCount  = Attendance::whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->count();

        return view('admin.attendances.index', compact(
            'attendances',
            'todayCount',
            'monthCount'
        ));
    }

    // -------------------------------------------------------
    // CREATE — form manual check-in
    // -------------------------------------------------------
    public function create()
    {
        return view('admin.attendances.create');
    }

    // -------------------------------------------------------
    // STORE — proses manual check-in
    // -------------------------------------------------------
    public function store(Request $request)
    {
        $request->validate([
            'member_code' => 'required|string',
        ]);

        $result = $this->attendanceService->checkIn(
            identifier: trim($request->member_code),
            method: 'member_code'
        );

        if (!$result['success']) {
            return back()
                ->withInput()
                ->with('error', $result['message']);
        }

        return back()->with('success', $result['message']);
    }

    // -------------------------------------------------------
    // SHOW — detail satu kehadiran
    // -------------------------------------------------------
    public function show(Attendance $attendance)
    {
        $attendance->load(['member', 'payment.package']);

        return view('admin.attendances.show', compact('attendance'));
    }

    // -------------------------------------------------------
    // DESTROY — hapus kehadiran (rollback quota)
    // -------------------------------------------------------
    public function destroy(Attendance $attendance)
    {
        $payment = $attendance->payment;

        // Rollback quota
        $payment->increment('quota_remaining');

        // Jika payment expired karena quota habis, aktifkan kembali
        if ($payment->status === 'expired' && $payment->quota_remaining > 0) {
            $payment->update(['status' => 'active']);
            $attendance->member->update(['status' => 'active']);
        }

        $attendance->delete();

        return redirect()->route('admin.attendances.index')
            ->with('success', 'Kehadiran dihapus dan quota dikembalikan.');
    }
}
