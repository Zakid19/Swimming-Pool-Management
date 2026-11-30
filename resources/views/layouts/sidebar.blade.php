{{-- resources/views/layouts/sidebar.blade.php --}}
<aside class="w-64 bg-blue-900 text-white flex flex-col flex-shrink-0">

    {{-- Logo --}}
    <div class="px-6 py-5 border-b border-blue-800">
        <div class="flex items-center gap-3">
            <div class="bg-blue-500 rounded-full p-2">
                <i class="fa-solid fa-water-ladder text-white text-lg"></i>
            </div>
            <div>
                <p class="font-bold text-sm leading-tight">Swimming Pool</p>
                <p class="text-blue-300 text-xs">Management System</p>
            </div>
        </div>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 px-4 py-5 space-y-1 overflow-y-auto">

        {{-- Dashboard --}}
        <a href="{{ route('admin.dashboard') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition
                  {{ request()->routeIs('admin.dashboard') ? 'bg-blue-700 text-white' : 'text-blue-200 hover:bg-blue-800' }}">
            <i class="fa-solid fa-gauge-high w-4 text-center"></i>
            Dashboard
        </a>

        {{-- Divider --}}
        <p class="text-blue-500 text-xs font-semibold uppercase tracking-widest px-3 pt-4 pb-1">Master Data</p>

        {{-- Members --}}
        <a href="{{ route('admin.members.index') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition
                  {{ request()->routeIs('admin.members.*') ? 'bg-blue-700 text-white' : 'text-blue-200 hover:bg-blue-800' }}">
            <i class="fa-solid fa-users w-4 text-center"></i>
            Members
        </a>

        {{-- Packages --}}
        <a href="{{ route('admin.packages.index') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition
                  {{ request()->routeIs('admin.packages.*') ? 'bg-blue-700 text-white' : 'text-blue-200 hover:bg-blue-800' }}">
            <i class="fa-solid fa-box-open w-4 text-center"></i>
            Packages
        </a>

        {{-- Divider --}}
        <p class="text-blue-500 text-xs font-semibold uppercase tracking-widest px-3 pt-4 pb-1">Transaksi</p>

        {{-- Payments --}}
        {{-- resources/views/layouts/sidebar.blade.php --}}
        {{-- Ganti bagian link Payments dengan ini --}}

        <a href="{{ route('admin.payments.index') }}"
        class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition
                {{ request()->routeIs('admin.payments.*') ? 'bg-blue-700 text-white' : 'text-blue-200 hover:bg-blue-800' }}">
            <i class="fa-solid fa-money-bill-wave w-4 text-center"></i>
            Payments
            @php
                $unpaidCount = \App\Models\Payment::whereIn('payment_status', ['unpaid','partial'])
                    ->where('status','active')->count();
            @endphp
            @if($unpaidCount > 0)
            <span class="ml-auto bg-red-500 text-white text-xs rounded-full
                        px-1.5 py-0.5 leading-none">
                {{ $unpaidCount }}
            </span>
            @endif
        </a>

        {{-- Attendances --}}
        <a href="{{ route('admin.attendances.index') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition
                  {{ request()->routeIs('admin.attendances.*') ? 'bg-blue-700 text-white' : 'text-blue-200 hover:bg-blue-800' }}">
            <i class="fa-solid fa-clipboard-check w-4 text-center"></i>
            Attendances
        </a>

        {{-- Divider --}}
        <p class="text-blue-500 text-xs font-semibold uppercase tracking-widest px-3 pt-4 pb-1">Sistem</p>

        {{-- QR Booth --}}
        <a href="{{ route('booth.index') }}"
           target="_blank"
           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition text-blue-200 hover:bg-blue-800">
            <i class="fa-solid fa-qrcode w-4 text-center"></i>
            QR Booth
            <i class="fa-solid fa-arrow-up-right-from-square text-xs ml-auto"></i>
        </a>

    </nav>

    {{-- Footer Sidebar --}}
    <div class="px-6 py-4 border-t border-blue-800">
        <p class="text-blue-400 text-xs text-center">v1.0.0 &copy; {{ date('Y') }}</p>
    </div>

</aside>
