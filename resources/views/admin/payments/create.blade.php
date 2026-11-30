{{-- resources/views/admin/payments/create.blade.php --}}
@extends('layouts.app')
@section('title', 'Beli Paket')

@section('content')
<div class="max-w-2xl">
    <a href="{{ route('admin.payments.index') }}"
       class="text-sm text-blue-500 hover:underline mb-4 inline-block">
        &larr; Kembali
    </a>

    <div class="bg-white rounded-xl shadow-sm p-6">
        <h2 class="text-lg font-bold mb-6 text-gray-700">Pembelian Paket Baru</h2>

        <form action="{{ route('admin.payments.store') }}" method="POST" class="space-y-5">
            @csrf

            {{-- Pilih Member --}}
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Member</label>
                <select name="member_id" id="member_id" required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm
                               focus:outline-none focus:ring-2 focus:ring-blue-300">
                    <option value="">-- Pilih Member --</option>
                    @foreach($members as $member)
                    <option value="{{ $member->id }}"
                            data-code="{{ $member->member_code }}"
                            data-status="{{ $member->status }}"
                            {{ (old('member_id', $selectedMember?->id) == $member->id) ? 'selected' : '' }}>
                        {{ $member->name }} ({{ $member->member_code }})
                    </option>
                    @endforeach
                </select>
                @error('member_id')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Carry Quota (opsional) --}}
            <div id="carry-section" class="hidden">
                <label class="block text-sm font-medium text-gray-600 mb-1">
                    Carry Quota dari Paket Sebelumnya
                    <span class="text-gray-400 font-normal">(opsional)</span>
                </label>
                <select name="carry_from" id="carry_from"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm
                               focus:outline-none focus:ring-2 focus:ring-blue-300">
                    <option value="">-- Tidak carry quota --</option>
                </select>
                <p class="text-xs text-gray-400 mt-1">
                    Sisa quota paket lama akan dipindahkan ke paket baru (hanya 1x).
                </p>
            </div>

            {{-- Pilih Paket --}}
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Paket</label>
                <div class="grid grid-cols-1 gap-3" id="package-list">
                    @foreach($packages as $package)
                    <label class="flex items-center justify-between border border-gray-200 rounded-lg px-4 py-3
                                  cursor-pointer hover:border-blue-400 transition has-[:checked]:border-blue-500
                                  has-[:checked]:bg-blue-50">
                        <div class="flex items-center gap-3">
                            <input type="radio" name="package_id" value="{{ $package->id }}"
                                   data-price="{{ $package->price }}"
                                   data-meetings="{{ $package->max_meetings }}"
                                   data-days="{{ $package->duration_days }}"
                                   {{ old('package_id') == $package->id ? 'checked' : '' }}
                                   class="accent-blue-600">
                            <div>
                                <p class="font-medium text-sm text-gray-800">{{ $package->name }}</p>
                                <p class="text-xs text-gray-400">
                                    {{ $package->max_meetings }} sesi &bull; {{ $package->duration_days }} hari
                                </p>
                            </div>
                        </div>
                        <p class="font-bold text-blue-700 text-sm">
                            Rp {{ number_format($package->price, 0, ',', '.') }}
                        </p>
                    </label>
                    @endforeach
                </div>
                @error('package_id')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Summary Paket Terpilih --}}
            <div id="package-summary" class="hidden bg-blue-50 border border-blue-100 rounded-lg p-4 text-sm">
                <p class="font-semibold text-blue-800 mb-2">Ringkasan Paket</p>
                <div class="grid grid-cols-3 gap-3 text-center">
                    <div>
                        <p class="text-2xl font-bold text-blue-700" id="sum-sesi">-</p>
                        <p class="text-xs text-blue-400">Sesi</p>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-blue-700" id="sum-hari">-</p>
                        <p class="text-xs text-blue-400">Hari</p>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-blue-700" id="sum-harga">-</p>
                        <p class="text-xs text-blue-400">Total</p>
                    </div>
                </div>
            </div>

            {{-- Jumlah Bayar --}}
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">
                    Jumlah Bayar Sekarang
                </label>
                <div class="relative">
                    <span class="absolute left-3 top-2 text-sm text-gray-400">Rp</span>
                    <input type="number" name="amount_paid" id="amount_paid"
                           value="{{ old('amount_paid', 0) }}"
                           min="0" step="1000"
                           class="w-full border border-gray-300 rounded-lg pl-9 pr-3 py-2 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-blue-300">
                </div>
                <p class="text-xs text-gray-400 mt-1">
                    Isi 0 jika belum bayar. Bisa dilunasi nanti.
                </p>
                @error('amount_paid')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Lunas Sekarang shortcut --}}
            <div id="lunas-btn-wrap" class="hidden">
                <button type="button" id="btn-lunas"
                        class="text-xs text-blue-600 hover:underline">
                    Bayar lunas sekarang →
                </button>
            </div>

            {{-- Notes --}}
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">
                    Catatan <span class="text-gray-400 font-normal">(opsional)</span>
                </label>
                <textarea name="notes" rows="2"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm
                                 focus:outline-none focus:ring-2 focus:ring-blue-300"
                          placeholder="Catatan tambahan...">{{ old('notes') }}</textarea>
            </div>

            <div class="pt-2 flex gap-3">
                <button type="submit"
                        class="bg-blue-600 text-white px-6 py-2 rounded-lg text-sm
                               hover:bg-blue-700 transition">
                    Simpan Pembelian
                </button>
                <a href="{{ route('admin.payments.index') }}"
                   class="px-6 py-2 rounded-lg text-sm border border-gray-300
                          text-gray-600 hover:bg-gray-50 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
const packages         = @json($packages->keyBy('id'));
const allMembers       = @json($carryablePayments);

// Package radio → update summary
document.querySelectorAll('[name="package_id"]').forEach(radio => {
    radio.addEventListener('change', updateSummary);
});

function updateSummary() {
    const selected = document.querySelector('[name="package_id"]:checked');
    if (!selected) return;

    const price    = selected.dataset.price;
    const meetings = selected.dataset.meetings;
    const days     = selected.dataset.days;

    document.getElementById('sum-sesi').textContent  = meetings;
    document.getElementById('sum-hari').textContent  = days;
    document.getElementById('sum-harga').textContent =
        'Rp ' + Number(price).toLocaleString('id-ID');

    document.getElementById('package-summary').classList.remove('hidden');
    document.getElementById('lunas-btn-wrap').classList.remove('hidden');
}

// Tombol bayar lunas
document.getElementById('btn-lunas').addEventListener('click', () => {
    const selected = document.querySelector('[name="package_id"]:checked');
    if (selected) {
        document.getElementById('amount_paid').value = selected.dataset.price;
    }
});

// Member change → populate carry quota options
document.getElementById('member_id').addEventListener('change', function () {
    const memberId    = this.value;
    const carrySelect = document.getElementById('carry_from');
    const carrySection = document.getElementById('carry-section');

    carrySelect.innerHTML = '<option value="">-- Tidak carry quota --</option>';

    const memberPayments = allMembers[memberId];

    if (memberPayments && memberPayments.length > 0) {
        memberPayments.forEach(p => {
            const opt = document.createElement('option');
            opt.value       = p.id;
            opt.textContent = `${p.package_name} — sisa ${p.quota_remaining} sesi`;
            carrySelect.appendChild(opt);
        });
        carrySection.classList.remove('hidden');
    } else {
        carrySection.classList.add('hidden');
    }
});

// Trigger jika ada pre-selected member
document.getElementById('member_id').dispatchEvent(new Event('change'));
</script>
@endpush
@endsection
