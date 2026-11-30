{{-- resources/views/components/badge.blade.php --}}
@props([
    'color' => 'gray',
    'size'  => 'sm',
])

@php
    $colors = [
        'green'  => 'bg-green-100 text-green-700',
        'yellow' => 'bg-yellow-100 text-yellow-700',
        'red'    => 'bg-red-100 text-red-500',
        'blue'   => 'bg-blue-100 text-blue-700',
        'purple' => 'bg-purple-100 text-purple-700',
        'gray'   => 'bg-gray-100 text-gray-500',
    ];
    $sizes = [
        'xs' => 'px-1.5 py-0.5 text-xs',
        'sm' => 'px-2 py-1 text-xs',
        'md' => 'px-3 py-1 text-sm',
    ];
@endphp

<span {{ $attributes->merge([
    'class' => "inline-block rounded-full font-medium
                {$colors[$color]} {$sizes[$size]}"
]) }}>
    {{ $slot }}
</span>
