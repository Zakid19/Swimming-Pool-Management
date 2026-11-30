{{-- resources/views/admin/packages/create.blade.php --}}
@extends('layouts.app')
@section('title', 'Tambah Paket')

@section('content')
<div class="max-w-xl">
    <a href="{{ route('admin.packages.index') }}"
       class="text-sm text-blue-500 hover:underline mb-4 inline-block">
        &larr; Kembali
    </a>

    <div class="bg-white rounded-xl shadow-sm p-6">
        <h2 class="text-lg font-bold mb-6 text-gray-700">Tambah Paket Baru</h2>

        <form action="{{ route('admin.packages.store') }}" method="POST" class="space-y-4">
            @csrf

            {{-- Nama Paket --}}
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">
                    Nama Paket
                </label>
                <input type="text"
                       name="name"
                       value="{{ old('name') }}"
                       placeholder="contoh: Paket Silver 8x"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm
                              focus:outline-none focus:ring-2 focus:ring-blue-300">
                @error('name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Max Meetings & Duration dalam 1 row --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">
                        Jumlah Sesi
                    </label>
                    <div class="relative">
                        <input type="number"
                               name="max_meetings"
                               value="{{ old('max_meetings', 8) }}"
                               min="1"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-blue-300">
                        <span class="absolute right-3 top-2 text-xs text-gray-400">sesi</span>
                    </div>
                    @error('max_meetings')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">
                        Durasi Aktif
                    </label>
                    <div class="relative">
                        <input type="number"
                               name="duration_days"
                               value="{{ old('duration_days', 30) }}"
                               min="1"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-blue-300">
                        <span class="absolute right-3 top-2 text-xs text-gray-400">hari</span>
                    </div>
                    @error('duration_days')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Harga --}}
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">
                    Harga
                </label>
                <div class="relative">
                    <span class="absolute left-3 top-2 text-sm text-gray-400">Rp</span>
                    <input type="number"
                           name="price"
                           value="{{ old('price') }}"
                           min="0"
                           step="1000"
                           placeholder="0"
                           class="w-full border border-gray-300 rounded-lg pl-9 pr-3 py-2 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-blue-300">
                </div>
                @error('price')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Preview --}}
            <div class="bg-blue-50 border border-blue-100 rounded-lg p-4 text-sm text-blue-700">
                <p class="font-medium mb-1">Preview Paket:</p>
                <p class="text-xs text-blue-500">
                    Member mendapat <strong id="prev-sesi">8</strong> sesi
                    selama <strong id="prev-hari">30</strong> hari,
                    berlaku mulai tanggal pembelian.
                </p>
            </div>

            <div class="pt-2">
                <button type="submit"
                        class="bg-blue-600 text-white px-6 py-2 rounded-lg text-sm
                               hover:bg-blue-700 transition">
                    Simpan Paket
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    // Live preview
    const sesiInput = document.querySelector('[name="max_meetings"]');
    const hariInput = document.querySelector('[name="duration_days"]');
    const prevSesi  = document.getElementById('prev-sesi');
    const prevHari  = document.getElementById('prev-hari');

    sesiInput.addEventListener('input', () => prevSesi.textContent = sesiInput.value || 0);
    hariInput.addEventListener('input', () => prevHari.textContent = hariInput.value || 0);
</script>
@endpush
@endsection
