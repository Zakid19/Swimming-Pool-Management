{{-- resources/views/admin/payments/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Payments')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-xl font-bold text-gray-700">Daftar Payment</h2>
    <a href="{{ route('admin.payments.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700 transition">
        + Beli Paket
    </a>
</div>

{{-- Filter Bar --}}
<div class="bg-white rounded-xl shadow-sm p-4 mb-4">
    <form method="GET" class="flex flex-wrap gap-3 items-end">
        <div>
            <label class="block text-xs text-gray-500 mb-1">Cari Member</label>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Nama / Member Code"
                   class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm
                          focus:outline-none focus:ring-2 focus:ring-blue-300">
        </div>
        <div>
            <label class="block text-xs text-gray-500 mb-1">Status Paket</label>
            <select name="status"
                    class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm
                           focus:outline-none focus:ring-2 focus:ring-blue-300">
                <option value="">Semua</option>
                <option value="active"    {{ request('status') === 'active'    ? 'selected' : '' }}>Active</option>
                <option value="expired"   {{ request('status') === 'expired'   ? 'selected' : '' }}>Expired</option>
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
        </div>
        <div>
            <label class="block text-xs text-gray-500 mb-1">Status Bayar</label>
            <select name="payment_status"
                    class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm
                           focus:outline-none focus:ring-2 focus:ring-blue-300">
                <option value="">Semua</option>
                <option value="unpaid"  {{ request('payment_status') === 'unpaid'  ? 'selected' : '' }}>Unpaid</option>
                <option value="partial" {{ request('payment_status') === 'partial' ? 'selected' : '' }}>Partial</option>
                <option value="paid"    {{ request('payment_status') === 'paid'    ? 'selected' : '' }}>Paid</option>
            </select>
        </div>
        <button type="submit"
                class="bg-blue-600 text-white px-4 py-1.5 rounded-lg text-sm hover:bg-blue-700">
            Filter
        </button>
        @if(request()->hasAny(['search','status','payment_status']))
        <a href="{{ route('admin.payments.index') }}"
           class="text-sm text-gray-400 hover:underline py-1.5">Reset</a>
        @endif
    </form>
</div>

{{-- Table --}}
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
            <tr>
                <th class="px-4 py-3 text-left">Member</th>
                <th class="px-4 py-3 text-left">Paket</th>
                <th class="px-4 py-3 text-center">Quota</th>
                <th class="px-4 py-3 text-center">Masa Aktif</th>
                <th class="px-4 py-3 text-right">Tagihan</th>
                <th class="px-4 py-3 text-center">Bayar</th>
                <th class="px-4 py-3 text-center">Status</th>
                <th class="px-4 py-3 text-left">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($payments as $payment)
            <tr class="hover:bg-gray-50">

                {{-- Member --}}
                <td class="px-4 py-3">
                    <p class="font-medium text-gray-800">{{ $payment->member->name }}</p>
                    <p class="text-xs text-blue-500 font-mono">{{ $payment->member->member_code }}</p>
                </td>

                {{-- Paket --}}
                <td class="px-4 py-3 text-gray-600">{{ $payment->package->name }}</td>

                {{-- Quota --}}
                <td class="px-4 py-3 text-center">
                    <span class="font-semibold {{ $payment->quota_remaining <= 2 ? 'text-red-500' : 'text-gray-700' }}">
                        {{ $payment->quota_remaining }}
                    </span>
                    <span class="text-gray-400 text-xs">/ {{ $payment->package->max_meetings }}</span>
                </td>

                {{-- Masa Aktif --}}
                <td class="px-4 py-3 text-center text-xs text-gray-500">
                    {{ $payment->start_date->format('d M') }}
                    –
                    {{ $payment->end_date->format('d M Y') }}
                </td>

                {{-- Tagihan --}}
                <td class="px-4 py-3 text-right">
                    <p class="font-semibold">Rp {{ number_format($payment->total_price, 0, ',', '.') }}</p>
                    @if(!$payment->isFullyPaid())
                    <p class="text-xs text-red-400">
                        Sisa: Rp {{ number_format($payment->remainingBill(), 0, ',', '.') }}
                    </p>
                    @endif
                </td>

                {{-- Status Bayar --}}
                <td class="px-4 py-3 text-center">
                    @php
                        $badgeColor = match($payment->payment_status) {
                            'paid'    => 'bg-green-100 text-green-700',
                            'partial' => 'bg-yellow-100 text-yellow-700',
                            default   => 'bg-red-100 text-red-500',
                        };
                    @endphp
                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ $badgeColor }}">
                        {{ ucfirst($payment->payment_status) }}
                    </span>
                </td>

                {{-- Status Paket --}}
                <td class="px-4 py-3 text-center">
                    @php
                        $statusColor = match($payment->status) {
                            'active'    => 'bg-blue-100 text-blue-700',
                            'expired'   => 'bg-gray-100 text-gray-500',
                            'cancelled' => 'bg-red-100 text-red-500',
                        };
                    @endphp
                    <span class="px-2 py-1 rounded-full text-xs {{ $statusColor }}">
                        {{ ucfirst($payment->status) }}
                    </span>
                </td>

                {{-- Aksi --}}
                <td class="px-4 py-3">
                    <div class="flex gap-2">
                        <a href="{{ route('admin.payments.show', $payment) }}"
                           class="text-blue-500 hover:underline text-xs">Detail</a>
                        @if(!$payment->isFullyPaid())
                        <a href="{{ route('admin.payments.add-payment.form', $payment) }}"
                           class="text-green-500 hover:underline text-xs">Bayar</a>
                        @endif
                    </div>
                </td>

            </tr>
            @empty
            <tr>
                <td colspan="8" class="px-4 py-8 text-center text-gray-400">
                    Belum ada data payment.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="px-4 py-3 border-t">
        {{ $payments->links() }}
    </div>
</div>
@endsection
