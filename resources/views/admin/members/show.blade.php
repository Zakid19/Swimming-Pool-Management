{{-- resources/views/admin/members/show.blade.php --}}
@extends('layouts.app')
@section('title', 'Detail Member')

@section('content')
<div class="max-w-3xl space-y-6">
    <a href="{{ route('admin.members.index') }}"
       class="text-sm text-blue-500 hover:underline inline-block">
        &larr; Kembali
    </a>

    {{-- Info Member --}}
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-xs text-gray-400 mb-1">Member Code</p>
                <p class="font-mono text-blue-600 font-bold text-lg">{{ $member->member_code }}</p>
                <p class="text-xl font-bold text-gray-800 mt-1">{{ $member->name }}</p>
                <p class="text-sm text-gray-500">{{ $member->phone ?? '-' }} &bull; {{ $member->email ?? '-' }}</p>
            </div>
            <span class="px-3 py-1 rounded-full text-sm font-medium
                {{ $member->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                {{ ucfirst($member->status) }}
            </span>
        </div>
    </div>

    {{-- Payment History --}}
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="font-semibold text-gray-700 mb-4">Riwayat Pembayaran</h3>
        @forelse($member->payments as $payment)
        <div class="border rounded-lg p-4 mb-3">
            <div class="flex justify-between items-center">
                <div>
                    <p class="font-medium text-sm">{{ $payment->package->name }}</p>
                    <p class="text-xs text-gray-400">
                        {{ $payment->start_date->format('d M Y') }} –
                        {{ $payment->end_date->format('d M Y') }}
                    </p>
                </div>
                <div class="text-right">
                    <p class="text-sm font-semibold">Sisa: {{ $payment->quota_remaining }} sesi</p>
                    <span class="text-xs px-2 py-0.5 rounded-full
                        {{ $payment->payment_status === 'paid' ? 'bg-green-100 text-green-700' :
                           ($payment->payment_status === 'partial' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-600') }}">
                        {{ ucfirst($payment->payment_status) }}
                    </span>
                </div>
            </div>
        </div>
        @empty
        <p class="text-sm text-gray-400">Belum ada riwayat pembayaran.</p>
        @endforelse
    </div>

    {{-- Attendance History --}}
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="font-semibold text-gray-700 mb-4">10 Kehadiran Terakhir</h3>
        @forelse($member->attendances as $att)
        <div class="flex justify-between items-center py-2 border-b last:border-0">
            <p class="text-sm">{{ $att->date->format('d M Y') }}</p>
            <p class="text-xs text-gray-400">{{ $att->checked_in_at->format('H:i') }} WIB</p>
            <span class="text-xs bg-blue-50 text-blue-600 px-2 py-0.5 rounded-full">
                {{ $att->method === 'qr_code' ? 'QR Code' : 'Manual' }}
            </span>
        </div>
        @empty
        <p class="text-sm text-gray-400">Belum ada kehadiran.</p>
        @endforelse
    </div>
</div>
@endsection
