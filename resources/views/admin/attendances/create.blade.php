{{-- resources/views/admin/attendances/create.blade.php --}}
@extends('layouts.app')
@section('title', 'Manual Check-in')

@section('content')
<div class="max-w-lg mx-auto">

    <a href="{{ route('admin.attendances.index') }}"
       class="text-sm text-blue-500 hover:underline mb-4 inline-block">
        &larr; Kembali
    </a>

    {{-- Form Check-in --}}
    <div class="bg-white rounded-xl shadow-sm p-6 mb-5">
        <h2 class="text-lg font-bold text-gray-700 mb-1">Manual Check-in</h2>
        <p class="text-sm text-gray-400 mb-6">
            Masukkan Member Code untuk mencatat kehadiran.
        </p>

        <form action="{{ route('admin.attendances.store') }}"
              method="POST"
              class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">
                    Member Code
                </label>
                <div class="flex gap-2">
                    <input type="text"
                           name="member_code"
                           id="member_code"
                           value="{{ old('member_code') }}"
                           placeholder="SPM-XXXXXX"
                           autofocus
                           class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm
                                  font-mono tracking-widest focus:outline-none
                                  focus:ring-2 focus:ring-blue-300 uppercase">
                    <button type="submit"
                            class="bg-blue-600 text-white px-5 py-2 rounded-lg text-sm
                                   hover:bg-blue-700 transition">
                        Check-in
                    </button>
                </div>
                @error('member_code')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

        </form>
    </div>

    {{-- Result Flash --}}
    @if(session('success'))
    <div class="bg-green-50 border border-green-200 rounded-xl p-5 text-center">
        <div class="text-green-500 text-4xl mb-2">✓</div>
        <p class="font-semibold text-green-700">{{ session('success') }}</p>
    </div>
    @endif

    @if(session('error'))
    <div class="bg-red-50 border border-red-200 rounded-xl p-5 text-center">
        <div class="text-red-400 text-4xl mb-2">✗</div>
        <p class="font-semibold text-red-600">{{ session('error') }}</p>
    </div>
    @endif

    {{-- Kehadiran Hari Ini --}}
    <div class="bg-white rounded-xl shadow-sm p-6 mt-5">
        <h3 class="font-semibold text-gray-700 mb-4">
            Kehadiran Hari Ini
            <span class="text-xs text-gray-400 font-normal ml-1">
                {{ now()->format('d M Y') }}
            </span>
        </h3>

        @php
            $todayAttendances = \App\Models\Attendance::with('member')
                ->whereDate('date', today())
                ->latest('checked_in_at')
                ->get();
        @endphp

        @forelse($todayAttendances as $att)
        <div class="flex justify-between items-center py-2.5 border-b last:border-0">
            <div>
                <p class="text-sm font-medium text-gray-800">{{ $att->member->name }}</p>
                <p class="text-xs font-mono text-blue-400">{{ $att->member->member_code }}</p>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-600">{{ $att->checked_in_at->format('H:i') }}</p>
                <span class="text-xs {{ $att->method === 'qr_code'
                    ? 'text-purple-500'
                    : 'text-blue-400' }}">
                    {{ $att->method === 'qr_code' ? 'QR' : 'Manual' }}
                </span>
            </div>
        </div>
        @empty
        <p class="text-sm text-gray-400 text-center py-4">
            Belum ada kehadiran hari ini.
        </p>
        @endforelse

        @if($todayAttendances->isNotEmpty())
        <div class="mt-3 pt-3 border-t text-center">
            <p class="text-xs text-gray-400">
                Total: <strong class="text-gray-700">{{ $todayAttendances->count() }}</strong> member hadir
            </p>
        </div>
        @endif
    </div>

</div>
@endsection
