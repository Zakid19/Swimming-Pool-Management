{{-- resources/views/components/empty-state.blade.php --}}
@props([
    'icon'    => 'fa-solid fa-inbox',
    'title'   => 'Tidak ada data',
    'message' => '',
])

<div {{ $attributes->merge(['class' => 'text-center py-12']) }}>
    <i class="{{ $icon }} text-4xl text-gray-200 mb-3"></i>
    <p class="font-medium text-gray-400">{{ $title }}</p>
    @if($message)
    <p class="text-sm text-gray-300 mt-1">{{ $message }}</p>
    @endif
    {{ $slot }}
</div>
