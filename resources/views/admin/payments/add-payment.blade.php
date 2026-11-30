{{-- resources/views/admin/payments/add-payment.blade.php --}}
@extends('layouts.app')
@section('title', 'Tambah Pembayaran')

@section('content')
<div class="max-w-lg">
    <a href="{{ route('admin.payments.show', $payment) }}"
       class="text-sm text-blue-500 hover:underline mb-4 inline-block">
        &larr; Kembali ke Detail Payment
    </a>

    <div class="bg-white rounded-xl shadow-sm p-6">
        <h2 class="text-lg font-bold mb-1 text-gray-700">Tambah Pembayaran</h2>
        <p class="text-sm text-gray-400 mb-6">
            {{ $payment->member->name }} — {{ $payment->package->name }}
        </p>

        {{-- Ringkasan Tagihan --}}
        <div class="bg-gray-50 rounded-lg p-4 mb-6 space-y-2 text-sm">
            <div class="flex justify-between">
                <span class="text-gray-500">Total Tagihan</span>
                <span class="font-semibold">
                    Rp {{ number_format($payment->total_price, 0, ',', '.') }}
                </span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Sudah Dibayar</span>
                <span class="font-semibold text-green-600">
                    Rp {{ number_format($payment->amount_paid, 0, ',', '.') }}
                </span>
            </div>
            <div class="flex justify-between border-t pt-2">
                <span class="text-gray-700 font-medium">Sisa Tagihan</span>
                <span class="font-bold text-red-500">
                    Rp {{ number_format($payment->remainingBill(), 0, ',', '.') }}
                </span>
            </div>
        </div>

        <form action="{{ route('admin.payments.add-payment.store', $payment) }}"
              method="POST"
              class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">
                    Jumlah Bayar
                </label>
                <div class="relative">
                    <span class="absolute left-3 top-2 text-sm text-gray-400">Rp</span>
                    <input type="number"
                           name="amount"
                           id="amount"
                           value="{{ old('amount') }}"
                           min="1"
                           max="{{ $payment->remainingBill() }}"
                           step="1000"
                           class="w-full border border-gray-300 rounded-lg pl-9 pr-3 py-2 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-blue-300">
                </div>
                @error('amount')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Shortcut Lunas --}}
            <button type="button"
                    onclick="document.getElementById('amount').value = {{ $payment->remainingBill() }}"
                    class="text-xs text-blue-600 hover:underline">
                Bayar sisa tagihan sekarang (Rp {{ number_format($payment->remainingBill(), 0, ',', '.') }}) →
            </button>

            <div class="pt-2 flex gap-3">
                <button type="submit"
                        class="bg-green-600 text-white px-6 py-2 rounded-lg text-sm
                               hover:bg-green-700 transition">
                    Simpan Pembayaran
                </button>
                <a href="{{ route('admin.payments.show', $payment) }}"
                   class="px-6 py-2 rounded-lg text-sm border border-gray-300
                          text-gray-600 hover:bg-gray-50 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
