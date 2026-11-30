<?php
// app/Http/Controllers/Admin/DashboardController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Member;
use App\Models\Package;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'stats'            => $this->getStats(),
            'revenueMonthly'   => $this->getRevenueMonthly(),
            'attendanceWeekly' => $this->getAttendanceWeekly(),
            'topMembers'       => $this->getTopMembers(),
            'recentPayments'   => $this->getRecentPayments(),
            'recentAttendances' => $this->getRecentAttendances(),
            'packageStats'     => $this->getPackageStats(),
            'unpaidPayments'   => $this->getUnpaidPayments(),
        ]);
    }

    // -------------------------------------------------------
    // SUMMARY STATS — kartu ringkasan utama
    // -------------------------------------------------------
    private function getStats(): array
    {
        $now = now();

        return [
            // Member
            'total_members'    => Member::count(),
            'active_members'   => Member::where('status', 'active')->count(),
            'inactive_members' => Member::where('status', 'inactive')->count(),
            'new_members_month' => Member::whereMonth('created_at', $now->month)
                ->whereYear('created_at', $now->year)
                ->count(),

            // Attendance
            'today_attendance' => Attendance::whereDate('date', today())->count(),
            'week_attendance'  => Attendance::whereBetween('date', [
                now()->startOfWeek(),
                now()->endOfWeek(),
            ])->count(),
            'month_attendance' => Attendance::whereMonth('date', $now->month)
                ->whereYear('date', $now->year)
                ->count(),

            // Payment / Revenue
            'total_revenue'    => Payment::sum('amount_paid'),
            'month_revenue'    => Payment::whereMonth('created_at', $now->month)
                ->whereYear('created_at', $now->year)
                ->sum('amount_paid'),
            'unpaid_count'     => Payment::whereIn('payment_status', ['unpaid', 'partial'])
                ->where('status', 'active')
                ->count(),
            'unpaid_amount'    => Payment::whereIn('payment_status', ['unpaid', 'partial'])
                ->where('status', 'active')
                ->selectRaw('SUM(total_price - amount_paid) as total')
                ->value('total') ?? 0,

            // Packages
            'active_packages'  => Package::where('is_active', true)->count(),
            'active_payments'  => Payment::where('status', 'active')->count(),
        ];
    }

    // -------------------------------------------------------
    // REVENUE 6 BULAN TERAKHIR
    // -------------------------------------------------------
    private function getRevenueMonthly(): array
    {
        $data = Payment::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('YEAR(created_at) as year'),
            DB::raw('SUM(amount_paid) as total')
        )
            ->where('created_at', '>=', now()->subMonths(5)->startOfMonth())
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        // Siapkan 6 bulan terakhir
        $months = collect();
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $found = $data->first(
                fn($d) =>
                $d->month == $date->month && $d->year == $date->year
            );
            $months->push([
                'label' => $date->format('M Y'),
                'total' => $found ? (float) $found->total : 0,
            ]);
        }

        return $months->all();
    }

    // -------------------------------------------------------
    // ATTENDANCE 7 HARI TERAKHIR
    // -------------------------------------------------------
    private function getAttendanceWeekly(): array
    {
        $data = Attendance::select(
            DB::raw('DATE(date) as day'),
            DB::raw('COUNT(*) as total')
        )
            ->where('date', '>=', now()->subDays(6)->toDateString())
            ->groupBy('day')
            ->orderBy('day')
            ->get()
            ->keyBy('day');

        $days = collect();
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $days->push([
                'label' => now()->subDays($i)->format('D, d M'),
                'total' => $data->has($date) ? (int) $data[$date]->total : 0,
            ]);
        }

        return $days->all();
    }

    // -------------------------------------------------------
    // TOP 5 MEMBER — paling sering hadir bulan ini
    // -------------------------------------------------------
    private function getTopMembers(): \Illuminate\Support\Collection
    {
        return Attendance::select('member_id', DB::raw('COUNT(*) as total'))
            ->with('member:id,name,member_code')
            ->whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->groupBy('member_id')
            ->orderByDesc('total')
            ->limit(5)
            ->get();
    }

    // -------------------------------------------------------
    // RECENT PAYMENTS — 5 transaksi terbaru
    // -------------------------------------------------------
    private function getRecentPayments(): \Illuminate\Support\Collection
    {
        return Payment::with(['member:id,name,member_code', 'package:id,name'])
            ->latest()
            ->limit(5)
            ->get();
    }

    // -------------------------------------------------------
    // RECENT ATTENDANCES — 8 kehadiran terbaru
    // -------------------------------------------------------
    private function getRecentAttendances(): \Illuminate\Support\Collection
    {
        return Attendance::with('member:id,name,member_code')
            ->latest('checked_in_at')
            ->limit(8)
            ->get();
    }

    // -------------------------------------------------------
    // PACKAGE STATS — distribusi paket aktif
    // -------------------------------------------------------
    private function getPackageStats(): \Illuminate\Support\Collection
    {
        return Payment::select('package_id', DB::raw('COUNT(*) as total'))
            ->with('package:id,name')
            ->where('status', 'active')
            ->groupBy('package_id')
            ->orderByDesc('total')
            ->get();
    }

    // -------------------------------------------------------
    // UNPAID PAYMENTS — tagihan belum lunas
    // -------------------------------------------------------
    private function getUnpaidPayments(): \Illuminate\Support\Collection
    {
        return Payment::with(['member:id,name,member_code', 'package:id,name'])
            ->whereIn('payment_status', ['unpaid', 'partial'])
            ->where('status', 'active')
            ->selectRaw('*, (total_price - amount_paid) as remaining')
            ->orderByDesc('remaining')
            ->limit(5)
            ->get();
    }
}
