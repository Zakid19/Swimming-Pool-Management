{{-- resources/views/components/stat-card.blade.php --}}
@props([
    'label'   => '',
    'value'   => '',
    'sub'     => '',
    'icon'    => 'fa-solid fa-chart-bar',
    'color'   => 'blue',
])

@php
    $colors = [
        'blue'   => ['bg' => 'bg-blue-100',   'icon' => 'text-blue-600'],
        'green'  => ['bg' => 'bg-green-100',  'icon' => 'text-green-600'],
        'red'    => ['bg' => 'bg-red-100',    'icon' => 'text-red-500'],
        'purple' => ['bg' => 'bg-purple-100', 'icon' => 'text-purple-600'],
        'yellow' => ['bg' => 'bg-yellow-100', 'icon' => 'text-yellow-600'],
    ];
    $c = $colors[$color] ?? $colors['blue'];
@endphp

<div {{ $attributes->merge(['class' => 'bg-white rounded-xl shadow-sm p-5']) }}>
    <div class="flex items-center justify-between mb-3">
        <p class="text-xs text-gray-400 font-medium uppercase tracking-wide">
            {{ $label }}
        </p>
        <div class="{{ $c['bg'] }} p-2 rounded-lg">
            <i class="{{ $icon }} {{ $c['icon'] }} text-sm"></i>
        </div>
    </div>
    <p class="text-3xl font-bold text-gray-800">{{ $value }}</p>
    @if($sub)
    <p class="text-xs text-gray-400 mt-1">{{ $sub }}</p>
    @endif
</div>
