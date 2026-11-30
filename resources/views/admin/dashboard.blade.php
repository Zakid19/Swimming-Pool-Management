{{-- resources/views/admin/dashboard.blade.php --}}
@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')

{{-- ============================================================ --}}
{{-- ROW 1 — STATS CARDS                                          --}}
{{-- ============================================================ --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">

    {{-- Member Aktif --}}
    <div class="bg-white rounded-xl shadow-sm p-5">
        <div class="flex items-center justify-between mb-3">
            <p class="text-xs text-gray-400 font-medium uppercase tracking-wide">
                Member Aktif
            </p>
            <div class="bg-blue-100 p-2 rounded-lg">
                <i class="fa-solid fa-users text-blue-600 text-sm"></i>
            </div>
        </div>
        <p class="text-3xl font-bold text-gray-800">{{ $stats['active_members'] }}</p>
        <p class="text-xs text-gray-400 mt-1">
            dari {{ $stats['total_members'] }} total member
        </p>
    </div>

    {{-- Hadir Hari Ini --}}
    <div class="bg-white rounded-xl shadow-sm p-5">
        <div class="flex items-center justify-between mb-3">
            <p class="text-xs text-gray-400 font-medium uppercase tracking-wide">
                Hadir Hari Ini
            </p>
            <div class="bg-green-100 p-2 rounded-lg">
                <i class="fa-solid fa-clipboard-check text-green-600 text-sm"></i>
            </div>
        </div>
        <p class="text-3xl font-bold text-gray-800">{{ $stats['today_attendance'] }}</p>
        <p class="text-xs text-gray-400 mt-1">
            {{ $stats['week_attendance'] }} kali minggu ini
        </p>
    </div>

    {{-- Revenue Bulan Ini --}}
    <div class="bg-white rounded-xl shadow-sm p-5">
        <div class="flex items-center justify-between mb-3">
            <p class="text-xs text-gray-400 font-medium uppercase tracking-wide">
                Revenue Bulan Ini
            </p>
            <div class="bg-emerald-100 p-2 rounded-lg">
                <i class="fa-solid fa-money-bill-wave text-emerald-600 text-sm"></i>
            </div>
        </div>
        <p class="text-2xl font-bold text-gray-800">
            Rp {{ number_format($stats['month_revenue'], 0, ',', '.') }}
        </p>
        <p class="text-xs text-gray-400 mt-1">
            Total: Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}
        </p>
    </div>

    {{-- Tagihan Belum Lunas --}}
    <div class="bg-white rounded-xl shadow-sm p-5">
        <div class="flex items-center justify-between mb-3">
            <p class="text-xs text-gray-400 font-medium uppercase tracking-wide">
                Belum Lunas
            </p>
            <div class="bg-red-100 p-2 rounded-lg">
                <i class="fa-solid fa-triangle-exclamation text-red-500 text-sm"></i>
            </div>
        </div>
        <p class="text-3xl font-bold text-gray-800">{{ $stats['unpaid_count'] }}</p>
        <p class="text-xs text-red-400 mt-1">
            Rp {{ number_format($stats['unpaid_amount'], 0, ',', '.') }} outstanding
        </p>
    </div>

</div>

{{-- ============================================================ --}}
{{-- ROW 2 — GRAFIK                                               --}}
{{-- ============================================================ --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">

    {{-- Revenue 6 Bulan --}}
    <div class="bg-white rounded-xl shadow-sm p-5">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h3 class="font-semibold text-gray-700">Revenue Bulanan</h3>
                <p class="text-xs text-gray-400">6 bulan terakhir</p>
            </div>
            <i class="fa-solid fa-chart-bar text-blue-300 text-xl"></i>
        </div>
        <canvas id="revenueChart" height="160"></canvas>
    </div>

    {{-- Attendance 7 Hari --}}
    <div class="bg-white rounded-xl shadow-sm p-5">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h3 class="font-semibold text-gray-700">Kehadiran Harian</h3>
                <p class="text-xs text-gray-400">7 hari terakhir</p>
            </div>
            <i class="fa-solid fa-chart-line text-green-300 text-xl"></i>
        </div>
        <canvas id="attendanceChart" height="160"></canvas>
    </div>

</div>

{{-- ============================================================ --}}
{{-- ROW 3 — PACKAGE STATS + TOP MEMBERS                         --}}
{{-- ============================================================ --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">

    {{-- Distribusi Paket Aktif --}}
    <div class="bg-white rounded-xl shadow-sm p-5">
        <h3 class="font-semibold text-gray-700 mb-4">Distribusi Paket Aktif</h3>

        @forelse($packageStats as $stat)
        @php
            $total = $packageStats->sum('total');
            $pct   = $total > 0 ? round(($stat->total / $total) * 100) : 0;
        @endphp
        <div class="mb-3">
            <div class="flex justify-between text-sm mb-1">
                <span class="text-gray-600 font-medium">
                    {{ $stat->package->name ?? 'Unknown' }}
                </span>
                <span class="text-gray-400">
                    {{ $stat->total }} member ({{ $pct }}%)
                </span>
            </div>
            <div class="w-full bg-gray-100 rounded-full h-2">
                <div class="h-2 rounded-full bg-blue-500 transition-all"
                     style="width: {{ $pct }}%"></div>
            </div>
        </div>
        @empty
        <p class="text-sm text-gray-400 py-4 text-center">
            Tidak ada paket aktif.
        </p>
        @endforelse
    </div>

    {{-- Top 5 Member Rajin --}}
    <div class="bg-white rounded-xl shadow-sm p-5">
        <h3 class="font-semibold text-gray-700 mb-4">
            Top Member Bulan Ini
            <span class="text-xs text-gray-400 font-normal">
                — {{ now()->format('M Y') }}
            </span>
        </h3>

        @forelse($topMembers as $i => $item)
        <div class="flex items-center gap-3 py-2.5
                    {{ !$loop->last ? 'border-b border-gray-50' : '' }}">
            <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold
                {{ $i === 0 ? 'bg-yellow-400 text-white' :
                   ($i === 1 ? 'bg-gray-300 text-gray-700' :
                   ($i === 2 ? 'bg-orange-300 text-white' : 'bg-gray-100 text-gray-500')) }}">
                {{ $i + 1 }}
            </div>
            <div class="flex-1">
                <p class="text-sm font-medium text-gray-800">
                    {{ $item->member->name }}
                </p>
                <p class="text-xs font-mono text-blue-400">
                    {{ $item->member->member_code }}
                </p>
            </div>
            <div class="text-right">
                <p class="font-bold text-gray-700">{{ $item->total }}</p>
                <p class="text-xs text-gray-400">sesi</p>
            </div>
        </div>
        @empty
        <p class="text-sm text-gray-400 py-4 text-center">
            Belum ada kehadiran bulan ini.
        </p>
        @endforelse
    </div>

</div>

{{-- ============================================================ --}}
{{-- ROW 4 — RECENT ACTIVITY + UNPAID                            --}}
{{-- ============================================================ --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">

    {{-- Recent Payments --}}
    <div class="bg-white rounded-xl shadow-sm p-5">
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-semibold text-gray-700">Transaksi Terbaru</h3>
            <a href="{{ route('admin.payments.index') }}"
               class="text-xs text-blue-500 hover:underline">
                Lihat semua →
            </a>
        </div>

        @forelse($recentPayments as $payment)
        <div class="flex items-center justify-between py-2.5
                    {{ !$loop->last ? 'border-b border-gray-50' : '' }}">
            <div>
                <p class="text-sm font-medium text-gray-800">
                    {{ $payment->member->name }}
                </p>
                <p class="text-xs text-gray-400">
                    {{ $payment->package->name }} ·
                    {{ $payment->created_at->diffForHumans() }}
                </p>
            </div>
            <div class="text-right">
                <p class="text-sm font-semibold text-gray-700">
                    Rp {{ number_format($payment->amount_paid, 0, ',', '.') }}
                </p>
                @php
                    $badgeColor = match($payment->payment_status) {
                        'paid'    => 'bg-green-100 text-green-700',
                        'partial' => 'bg-yellow-100 text-yellow-700',
                        default   => 'bg-red-100 text-red-500',
                    };
                @endphp
                <span class="text-xs px-1.5 py-0.5 rounded-full {{ $badgeColor }}">
                    {{ ucfirst($payment->payment_status) }}
                </span>
            </div>
        </div>
        @empty
        <p class="text-sm text-gray-400 py-4 text-center">
            Belum ada transaksi.
        </p>
        @endforelse
    </div>

    {{-- Recent Attendances --}}
    <div class="bg-white rounded-xl shadow-sm p-5">
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-semibold text-gray-700">Kehadiran Terbaru</h3>
            <a href="{{ route('admin.attendances.index') }}"
               class="text-xs text-blue-500 hover:underline">
                Lihat semua →
            </a>
        </div>

        @forelse($recentAttendances as $att)
        <div class="flex items-center justify-between py-2.5
                    {{ !$loop->last ? 'border-b border-gray-50' : '' }}">
            <div>
                <p class="text-sm font-medium text-gray-800">
                    {{ $att->member->name }}
                </p>
                <p class="text-xs text-gray-400">
                    {{ $att->checked_in_at->format('d M, H:i') }}
                </p>
            </div>
            <span class="text-xs px-2 py-0.5 rounded-full
                {{ $att->method === 'qr_code'
                    ? 'bg-purple-100 text-purple-600'
                    : 'bg-blue-100 text-blue-600' }}">
                {{ $att->method === 'qr_code' ? 'QR' : 'Manual' }}
            </span>
        </div>
        @empty
        <p class="text-sm text-gray-400 py-4 text-center">
            Belum ada kehadiran.
        </p>
        @endforelse
    </div>

</div>

{{-- ============================================================ --}}
{{-- ROW 5 — TAGIHAN BELUM LUNAS                                 --}}
{{-- ============================================================ --}}
@if($unpaidPayments->isNotEmpty())
<div class="bg-white rounded-xl shadow-sm p-5 mb-6">
    <div class="flex justify-between items-center mb-4">
        <div>
            <h3 class="font-semibold text-gray-700">Tagihan Belum Lunas</h3>
            <p class="text-xs text-gray-400">
                {{ $stats['unpaid_count'] }} tagihan ·
                outstanding Rp {{ number_format($stats['unpaid_amount'], 0, ',', '.') }}
            </p>
        </div>
        <a href="{{ route('admin.payments.index', ['payment_status' => 'partial']) }}"
           class="text-xs text-blue-500 hover:underline">
            Lihat semua →
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="text-xs text-gray-400 uppercase">
                <tr>
                    <th class="pb-2 text-left">Member</th>
                    <th class="pb-2 text-left">Paket</th>
                    <th class="pb-2 text-right">Total</th>
                    <th class="pb-2 text-right">Dibayar</th>
                    <th class="pb-2 text-right font-semibold text-red-400">Sisa</th>
                    <th class="pb-2 text-center">Status</th>
                    <th class="pb-2"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($unpaidPayments as $payment)
                <tr>
                    <td class="py-2.5">
                        <p class="font-medium text-gray-800">
                            {{ $payment->member->name }}
                        </p>
                        <p class="text-xs font-mono text-blue-400">
                            {{ $payment->member->member_code }}
                        </p>
                    </td>
                    <td class="py-2.5 text-gray-500 text-xs">
                        {{ $payment->package->name }}
                    </td>
                    <td class="py-2.5 text-right text-gray-600">
                        Rp {{ number_format($payment->total_price, 0, ',', '.') }}
                    </td>
                    <td class="py-2.5 text-right text-green-600">
                        Rp {{ number_format($payment->amount_paid, 0, ',', '.') }}
                    </td>
                    <td class="py-2.5 text-right font-semibold text-red-500">
                        Rp {{ number_format($payment->remaining, 0, ',', '.') }}
                    </td>
                    <td class="py-2.5 text-center">
                        <span class="text-xs px-2 py-0.5 rounded-full
                            {{ $payment->payment_status === 'partial'
                                ? 'bg-yellow-100 text-yellow-700'
                                : 'bg-red-100 text-red-500' }}">
                            {{ ucfirst($payment->payment_status) }}
                        </span>
                    </td>
                    <td class="py-2.5 text-right">
                        <a href="{{ route('admin.payments.add-payment.form', $payment) }}"
                           class="text-xs text-blue-500 hover:underline">
                            Bayar →
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

@endsection

{{-- ============================================================ --}}
{{-- CHART.JS                                                     --}}
{{-- ============================================================ --}}
@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
// Data dari Laravel
const revenueData    = @json($revenueMonthly);
const attendanceData = @json($attendanceWeekly);

// Shared options
const gridColor  = '#f1f5f9';
const fontColor  = '#94a3b8';
const fontFamily = "'Inter', 'sans-serif'";

// -------------------------------------------------------
// REVENUE CHART — Bar
// -------------------------------------------------------
new Chart(document.getElementById('revenueChart'), {
    type: 'bar',
    data: {
        labels:   revenueData.map(d => d.label),
        datasets: [{
            label:           'Revenue (Rp)',
            data:            revenueData.map(d => d.total),
            backgroundColor: revenueData.map((_, i) =>
                i === revenueData.length - 1
                    ? 'rgba(59,130,246,0.85)'
                    : 'rgba(59,130,246,0.3)'
            ),
            borderColor:     'rgba(59,130,246,1)',
            borderWidth:     1.5,
            borderRadius:    6,
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: ctx => ' Rp ' + ctx.raw.toLocaleString('id-ID'),
                }
            }
        },
        scales: {
            x: {
                grid:  { display: false },
                ticks: { color: fontColor, font: { size: 11 } }
            },
            y: {
                grid:  { color: gridColor },
                ticks: {
                    color: fontColor,
                    font:  { size: 11 },
                    callback: v => 'Rp ' + (v / 1000) + 'k'
                },
                beginAtZero: true,
            }
        }
    }
});

// -------------------------------------------------------
// ATTENDANCE CHART — Line
// -------------------------------------------------------
new Chart(document.getElementById('attendanceChart'), {
    type: 'line',
    data: {
        labels:   attendanceData.map(d => d.label),
        datasets: [{
            label:           'Kehadiran',
            data:            attendanceData.map(d => d.total),
            borderColor:     'rgba(16,185,129,1)',
            backgroundColor: 'rgba(16,185,129,0.08)',
            borderWidth:     2.5,
            pointBackgroundColor: 'rgba(16,185,129,1)',
            pointRadius:     4,
            pointHoverRadius: 6,
            fill:            true,
            tension:         0.4,
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: ctx => ' ' + ctx.raw + ' member hadir',
                }
            }
        },
        scales: {
            x: {
                grid:  { display: false },
                ticks: { color: fontColor, font: { size: 10 } }
            },
            y: {
                grid:  { color: gridColor },
                ticks: {
                    color:     fontColor,
                    font:      { size: 11 },
                    stepSize:  1,
                    precision: 0,
                },
                beginAtZero: true,
            }
        }
    }
});
</script>
@endpush
