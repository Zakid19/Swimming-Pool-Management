{{-- resources/views/admin/attendances/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Attendances')

@section('content')

{{-- Summary Cards --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl shadow-sm p-4 col-span-2 md:col-span-1">
        <p class="text-xs text-gray-400 mb-1">Hadir Hari Ini</p>
        <p class="text-3xl font-bold text-blue-600">{{ $todayCount }}</p>
        <p class="text-xs text-gray-400 mt-1">{{ now()->format('d M Y') }}</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-4 col-span-2 md:col-span-1">
        <p class="text-xs text-gray-400 mb-1">Hadir Bulan Ini</p>
        <p class="text-3xl font-bold text-green-600">{{ $monthCount }}</p>
        <p class="text-xs text-gray-400 mt-1">{{ now()->format('M Y') }}</p>
    </div>
</div>

{{-- Header & Action --}}
<div class="flex justify-between items-center mb-4">
    <h2 class="text-xl font-bold text-gray-700">Riwayat Kehadiran</h2>
    <a href="{{ route('admin.attendances.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm
              hover:bg-blue-700 transition">
        + Manual Check-in
    </a>
</div>

{{-- Filter Bar --}}
<div class="bg-white rounded-xl shadow-sm p-4 mb-4">
    <form method="GET" class="flex flex-wrap gap-3 items-end">

        <div>
            <label class="block text-xs text-gray-500 mb-1">Tanggal</label>
            <input type="date" name="date"
                   value="{{ request('date', today()->toDateString()) }}"
                   class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm
                          focus:outline-none focus:ring-2 focus:ring-blue-300">
        </div>

        <div>
            <label class="block text-xs text-gray-500 mb-1">Cari Member</label>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Nama / Member Code"
                   class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm
                          focus:outline-none focus:ring-2 focus:ring-blue-300">
        </div>

        <div>
            <label class="block text-xs text-gray-500 mb-1">Metode</label>
            <select name="method"
                    class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm
                           focus:outline-none focus:ring-2 focus:ring-blue-300">
                <option value="">Semua</option>
                <option value="member_code" {{ request('method') === 'member_code' ? 'selected' : '' }}>
                    Manual
                </option>
                <option value="qr_code" {{ request('method') === 'qr_code' ? 'selected' : '' }}>
                    QR Code
                </option>
            </select>
        </div>

        <button type="submit"
                class="bg-blue-600 text-white px-4 py-1.5 rounded-lg text-sm
                       hover:bg-blue-700">
            Filter
        </button>

        @if(request()->hasAny(['search', 'method']) || request('date') !== today()->toDateString())
        <a href="{{ route('admin.attendances.index') }}"
           class="text-sm text-gray-400 hover:underline py-1.5">
            Reset
        </a>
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
                <th class="px-4 py-3 text-center">Tanggal</th>
                <th class="px-4 py-3 text-center">Jam Masuk</th>
                <th class="px-4 py-3 text-center">Metode</th>
                <th class="px-4 py-3 text-center">Sisa Quota</th>
                <th class="px-4 py-3 text-left">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($attendances as $att)
            <tr class="hover:bg-gray-50">

                {{-- Member --}}
                <td class="px-4 py-3">
                    <p class="font-medium text-gray-800">{{ $att->member->name }}</p>
                    <p class="text-xs text-blue-500 font-mono">
                        {{ $att->member->member_code }}
                    </p>
                </td>

                {{-- Paket --}}
                <td class="px-4 py-3 text-gray-600 text-xs">
                    {{ $att->payment->package->name }}
                </td>

                {{-- Tanggal --}}
                <td class="px-4 py-3 text-center text-gray-600">
                    {{ $att->date->format('d M Y') }}
                </td>

                {{-- Jam --}}
                <td class="px-4 py-3 text-center text-gray-600">
                    {{ $att->checked_in_at->format('H:i') }}
                </td>

                {{-- Metode --}}
                <td class="px-4 py-3 text-center">
                    @if($att->method === 'qr_code')
                        <span class="px-2 py-1 rounded-full text-xs
                                     bg-purple-100 text-purple-700">
                            QR Code
                        </span>
                    @else
                        <span class="px-2 py-1 rounded-full text-xs
                                     bg-blue-100 text-blue-700">
                            Manual
                        </span>
                    @endif
                </td>

                {{-- Sisa Quota --}}
                <td class="px-4 py-3 text-center">
                    <span class="font-semibold
                        {{ $att->payment->quota_remaining <= 2
                            ? 'text-red-500'
                            : 'text-gray-700' }}">
                        {{ $att->payment->quota_remaining }} sesi
                    </span>
                </td>

                {{-- Aksi --}}
                <td class="px-4 py-3">
                    <div class="flex gap-2 items-center">
                        <a href="{{ route('admin.attendances.show', $att) }}"
                           class="text-blue-500 hover:underline text-xs">
                            Detail
                        </a>
                        <form action="{{ route('admin.attendances.destroy', $att) }}"
                              method="POST"
                              onsubmit="return confirm('Hapus kehadiran ini? Quota akan dikembalikan.')">
                            @csrf @method('DELETE')
                            <button class="text-red-400 hover:underline text-xs">
                                Hapus
                            </button>
                        </form>
                    </div>
                </td>

            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-4 py-10 text-center text-gray-400">
                    Tidak ada data kehadiran
                    @if(request('date'))
                        pada tanggal {{ \Carbon\Carbon::parse(request('date'))->format('d M Y') }}.
                    @else
                        hari ini.
                    @endif
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="px-4 py-3 border-t">
        {{ $attendances->links() }}
    </div>
</div>

@endsection
