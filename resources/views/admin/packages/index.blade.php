{{-- resources/views/admin/packages/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Packages')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-xl font-bold text-gray-700">Daftar Paket</h2>
    <a href="{{ route('admin.packages.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700 transition">
        + Tambah Paket
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
            <tr>
                <th class="px-4 py-3 text-left">Nama Paket</th>
                <th class="px-4 py-3 text-center">Sesi</th>
                <th class="px-4 py-3 text-center">Durasi</th>
                <th class="px-4 py-3 text-right">Harga</th>
                <th class="px-4 py-3 text-center">Status</th>
                <th class="px-4 py-3 text-left">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($packages as $package)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 font-medium text-gray-800">
                    {{ $package->name }}
                </td>
                <td class="px-4 py-3 text-center">
                    {{ $package->max_meetings }} sesi
                </td>
                <td class="px-4 py-3 text-center">
                    {{ $package->duration_days }} hari
                </td>
                <td class="px-4 py-3 text-right font-semibold text-blue-700">
                    Rp {{ number_format($package->price, 0, ',', '.') }}
                </td>
                <td class="px-4 py-3 text-center">
                    <span class="px-2 py-1 rounded-full text-xs font-medium
                        {{ $package->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-400' }}">
                        {{ $package->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </td>
                <td class="px-4 py-3">
                    <div class="flex items-center gap-3">
                        <a href="{{ route('admin.packages.edit', $package) }}"
                           class="text-yellow-500 hover:underline text-xs">
                            Edit
                        </a>

                        {{-- Toggle Aktif/Nonaktif --}}
                        <form action="{{ route('admin.packages.toggle', $package) }}" method="POST">
                            @csrf @method('PATCH')
                            <button class="text-xs {{ $package->is_active ? 'text-gray-400' : 'text-green-500' }} hover:underline">
                                {{ $package->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>
                        </form>

                        {{-- Hapus --}}
                        <form action="{{ route('admin.packages.destroy', $package) }}"
                              method="POST"
                              onsubmit="return confirm('Hapus paket ini?')">
                            @csrf @method('DELETE')
                            <button class="text-red-500 hover:underline text-xs">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-4 py-8 text-center text-gray-400">
                    Belum ada paket. Silakan tambah paket baru.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="px-4 py-3 border-t">
        {{ $packages->links() }}
    </div>
</div>
@endsection
