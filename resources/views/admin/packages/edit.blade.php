{{-- resources/views/admin/packages/edit.blade.php --}}
@extends('layouts.app')
@section('title', 'Edit Paket')

@section('content')
<div class="max-w-xl">
    <a href="{{ route('admin.packages.index') }}"
       class="text-sm text-blue-500 hover:underline mb-4 inline-block">
        &larr; Kembali
    </a>

    <div class="bg-white rounded-xl shadow-sm p-6">
        <h2 class="text-lg font-bold mb-6 text-gray-700">Edit Paket</h2>

        <form action="{{ route('admin.packages.update', $package) }}"
              method="POST"
              class="space-y-4">
            @csrf @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Nama Paket</label>
                <input type="text"
                       name="name"
                       value="{{ old('name', $package->name) }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm
                              focus:outline-none focus:ring-2 focus:ring-blue-300">
                @error('name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Jumlah Sesi</label>
                    <div class="relative">
                        <input type="number"
                               name="max_meetings"
                               value="{{ old('max_meetings', $package->max_meetings) }}"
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
                    <label class="block text-sm font-medium text-gray-600 mb-1">Durasi Aktif</label>
                    <div class="relative">
                        <input type="number"
                               name="duration_days"
                               value="{{ old('duration_days', $package->duration_days) }}"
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

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Harga</label>
                <div class="relative">
                    <span class="absolute left-3 top-2 text-sm text-gray-400">Rp</span>
                    <input type="number"
                           name="price"
                           value="{{ old('price', $package->price) }}"
                           min="0"
                           step="1000"
                           class="w-full border border-gray-300 rounded-lg pl-9 pr-3 py-2 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-blue-300">
                </div>
                @error('price')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Info jika sudah dipakai --}}
            @if($package->payments()->exists())
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 text-xs text-yellow-700">
                <i class="fa-solid fa-triangle-exclamation mr-1"></i>
                Paket ini sudah digunakan di {{ $package->payments()->count() }} transaksi.
                Perubahan tidak mempengaruhi transaksi yang sudah ada.
            </div>
            @endif

            <div class="pt-2">
                <button type="submit"
                        class="bg-blue-600 text-white px-6 py-2 rounded-lg text-sm
                               hover:bg-blue-700 transition">
                    Update Paket
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
