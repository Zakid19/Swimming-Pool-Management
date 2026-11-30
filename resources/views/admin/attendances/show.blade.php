{{-- resources/views/admin/attendances/show.blade.php --}}
@extends('layouts.app')
@section('title', 'Detail Kehadiran')

@section('content')
<div class="max-w-lg">

    <a href="{{ route('admin.attendances.index') }}"
       class="text-sm text-blue-500 hover:underline mb-4 inline-block">
        &larr; Kembali
    </a>

    <div class="bg-white rounded-xl shadow-sm p-6 space-y-5">

        <h2 class="text-lg font-bold text-gray-700">Detail Kehadiran</h2>

        {{-- Member Info --}}
        <div class="bg-gray-50 rounded-lg p-4">
            <p class="text-xs text-gray-400 mb-1">Member</p>
            <p class="font-bold text-gray-800 text-lg">{{ $attendance->member->name }}</p>
            <p class="font-mono text-blue-500 text-sm">{{ $attendance->member->member_code }}</p>
        </div>

        {{-- Detail Grid --}}
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-xs text-gray-400 mb-1">Tanggal</p>
                <p class="font-semibold text-gray-800">
                    {{ $attendance->date->format('l, d M Y') }}
                </p>
            </div>
            <div>
                <p class="text-xs text-gray-400 mb-1">Jam Masuk</p>
                <p class="font-semibold text-gray-800">
                    {{ $attendance->checked_in_at->format('H:i:s') }} WIB
                </p>
            </div>
            <div>
                <p class="text-xs text-gray-400 mb-1">Metode</p>
                <span class="px-2 py-1 rounded-full text-xs font-medium
                    {{ $attendance->method === 'qr_code'
                        ? 'bg-purple-100 text-purple-700'
                        : 'bg-blue-100 text-blue-700' }}">
                    {{ $attendance->method === 'qr_code' ? 'QR Code' : 'Manual' }}
                </span>
            </div>
            <div>
                <p class="text-xs text-gray-400 mb-1">Paket</p>
                <p class="font-semibold text-gray-800">
                    {{ $attendance->payment->package->name }}
                </p>
            </div>
            <div>
                <p class="text-xs text-gray-400 mb-1">Sisa Quota Saat Ini</p>
                <p class="font-semibold
                    {{ $attendance->payment->quota_remaining <= 2
                        ? 'text-red-500'
                        : 'text-gray-800' }}">
                    {{ $attendance->payment->quota_remaining }} sesi
                </p>
            </div>
            <div>
                <p class="text-xs text-gray-400 mb-1">Masa Aktif</p>
                <p class="font-semibold text-gray-800">
                    s/d {{ $attendance->payment->end_date->format('d M Y') }}
                </p>
            </div>
        </div>

        @if($attendance->notes)
        <div class="bg-gray-50 rounded-lg p-3 text-sm text-gray-600">
            <span class="font-medium">Catatan:</span> {{ $attendance->notes }}
        </div>
        @endif

        {{-- Action --}}
        <div class="pt-2 flex gap-3">
            <a href="{{ route('admin.payments.show', $attendance->payment) }}"
               class="text-sm text-blue-500 hover:underline">
                Lihat Payment →
            </a>
            <form action="{{ route('admin.attendances.destroy', $attendance) }}"
                  method="POST"
                  onsubmit="return confirm('Hapus kehadiran ini? Quota akan dikembalikan.')">
                @csrf @method('DELETE')
                <button class="text-sm text-red-400 hover:underline">
                    Hapus Kehadiran
                </button>
            </form>
        </div>

    </div>
</div>
@endsection
