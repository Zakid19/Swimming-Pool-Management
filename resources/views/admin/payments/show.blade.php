{{-- resources/views/admin/payments/show.blade.php --}}
@extends('layouts.app')
@section('title', 'Detail Payment')

@section('content')
<div class="max-w-3xl space-y-5">

    <a href="{{ route('admin.payments.index') }}"
       class="text-sm text-blue-500 hover:underline inline-block">
        &larr; Kembali
    </a>

    {{-- Header Card --}}
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex justify-between items-start flex-wrap gap-4">
            <div>
                <p class="text-xs text-gray-400">Member</p>
                <p class="text-xl font-bold text-gray-800">{{ $payment->member->name }}</p>
                <p class="text-sm font-mono text-blue-500">{{ $payment->member->member_code }}</p>
            </div>
            <div class="flex flex-col items-end gap-2">
                @php
                    $statusColor = match($payment->status) {
                        'active'  => 'bg-blue-100 text-blue-700',
                        'expired' => 'bg-gray-100 text-gray-500',
                        default   => 'bg-red-100 text-red-500',
                    };
                    $payColor = match($payment->payment_status) {
                        'paid'    => 'bg-green-100 text-green-700',
                        'partial' => 'bg-yellow-100 text-yellow-700',
                        default   => 'bg-red-100 text-red-500',
                    };
                @endphp
                <span class="px-3 py-1 rounded-full text-xs font-medium {{ $statusColor }}">
                    {{ ucfirst($payment->status) }}
                </span>
                <span class="px-3 py-1 rounded-full text-xs font-medium {{ $payColor }}">
                    {{ ucfirst($payment->payment_status) }}
                </span>
            </div>
        </div>
    </div>

    {{-- Info Grid --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @php
            $cards = [
                ['label' => 'Paket',        'value' => $payment->package->name],
                ['label' => 'Sisa Quota',   'value' => $payment->quota_remaining . ' sesi'],
                ['label' => 'Masa Aktif',   'value' => $payment->start_date->format('d M') . ' – ' . $payment->end_date->format('d M Y')],
                ['label' => 'Carry Quota',  'value' => $payment->carry_quota_used ? 'Sudah digunakan' : 'Belum'],
            ];
        @endphp
        @foreach($cards as $card)
        <div class="bg-white rounded-xl shadow-sm p-4">
            <p class="text-xs text-gray-400 mb-1">{{ $card['label'] }}</p>
            <p class="font-semibold text-gray-800 text-sm">{{ $card['value'] }}</p>
        </div>
        @endforeach
    </div>

    {{-- Pembayaran --}}
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-semibold text-gray-700">Informasi Pembayaran</h3>
            @if(!$payment->isFullyPaid())
            <a href="{{ route('admin.payments.add-payment.form', $payment) }}"
               class="bg-green-600 text-white px-4 py-1.5 rounded-lg text-xs hover:bg-green-700 transition">
                + Tambah Bayar
            </a>
            @endif
        </div>

        <div class="space-y-3">
            <div class="flex justify-between text-sm">
                <span class="text-gray-500">Total Tagihan</span>
                <span class="font-semibold">Rp {{ number_format($payment->total_price, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-500">Sudah Dibayar</span>
                <span class="font-semibold text-green-600">
                    Rp {{ number_format($payment->amount_paid, 0, ',', '.') }}
                </span>
            </div>
            @if(!$payment->isFullyPaid())
            <div class="flex justify-between text-sm border-t pt-3">
                <span class="text-gray-500 font-medium">Sisa Tagihan</span>
                <span class="font-bold text-red-500">
                    Rp {{ number_format($payment->remainingBill(), 0, ',', '.') }}
                </span>
            </div>
            @else
            <div class="flex justify-between text-sm border-t pt-3">
                <span class="text-green-600 font-medium">✓ Lunas</span>
            </div>
            @endif
        </div>

        {{-- Progress bar --}}
        @php
            $pct = $payment->total_price > 0
                ? min(100, round(($payment->amount_paid / $payment->total_price) * 100))
                : 0;
        @endphp
        <div class="mt-4">
            <div class="flex justify-between text-xs text-gray-400 mb-1">
                <span>Progress Bayar</span>
                <span>{{ $pct }}%</span>
            </div>
            <div class="w-full bg-gray-100 rounded-full h-2">
                <div class="h-2 rounded-full transition-all duration-300
                    {{ $pct >= 100 ? 'bg-green-500' : 'bg-blue-500' }}"
                     style="width: {{ $pct }}%"></div>
            </div>
        </div>

        @if($payment->notes)
        <div class="mt-4 bg-gray-50 rounded-lg p-3 text-xs text-gray-500">
            <span class="font-medium">Catatan:</span> {{ $payment->notes }}
        </div>
        @endif
    </div>

    {{-- Riwayat Kehadiran --}}
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="font-semibold text-gray-700 mb-4">
            Riwayat Kehadiran
            <span class="text-xs text-gray-400 font-normal">(20 terakhir)</span>
        </h3>
        @forelse($payment->attendances as $att)
        <div class="flex justify-between items-center py-2 border-b last:border-0 text-sm">
            <span class="text-gray-700">{{ $att->date->format('d M Y') }}</span>
            <span class="text-gray-400 text-xs">{{ $att->checked_in_at->format('H:i') }} WIB</span>
            <span class="text-xs px-2 py-0.5 rounded-full bg-blue-50 text-blue-600">
                {{ $att->method === 'qr_code' ? 'QR Code' : 'Manual' }}
            </span>
        </div>
        @empty
        <p class="text-sm text-gray-400">Belum ada kehadiran pada paket ini.</p>
        @endforelse
    </div>

</div>
@endsection
