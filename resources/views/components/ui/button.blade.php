{{-- Button component with consistent styles and variants. --}}
@props([
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
    'icon' => null,
    'iconPosition' => 'start',
    'href' => null,
])

@php
    $baseClasses = 'inline-flex items-center justify-center gap-2 rounded-lg border font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50';

    $variantClasses = match ($variant) {
        'secondary' => 'border-slate-200 bg-slate-50 text-slate-700 hover:bg-slate-100 focus-visible:ring-slate-400',
        'danger' => 'border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-100 focus-visible:ring-rose-400',
        'success' => 'border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 focus-visible:ring-emerald-400',
        'warning' => 'border-amber-200 bg-amber-50 text-amber-800 hover:bg-amber-100 focus-visible:ring-amber-400',
        'ghost' => 'border-transparent bg-transparent text-slate-600 hover:bg-slate-100 hover:text-slate-900 focus-visible:ring-slate-400',
        default => 'border-indigo-200 bg-indigo-50 text-indigo-700 hover:bg-indigo-100 focus-visible:ring-indigo-400',
    };

    $sizeClasses = match ($size) {
        'sm' => 'h-9 px-3 text-sm',
        'lg' => 'h-12 px-5 text-base',
        'icon' => 'h-10 w-10 p-0',
        default => 'h-11 px-4 text-base',
    };
@endphp

@if ($href)
    <a
        href="{{ $href }}"
        {{ $attributes->merge(['class' => "$baseClasses $variantClasses $sizeClasses"]) }}
    >
        @if ($icon && $iconPosition === 'start')
            <x-dynamic-component :component="$icon" class="h-4 w-4 shrink-0" />
        @endif

        {{ $slot }}

        @if ($icon && $iconPosition === 'end')
            <x-dynamic-component :component="$icon" class="h-4 w-4 shrink-0" />
        @endif
    </a>
@else
    <button
        {{ $attributes->merge([
            'type' => $type,
            'class' => "$baseClasses $variantClasses $sizeClasses",
        ]) }}
    >
        @if ($icon && $iconPosition === 'start')
            <x-dynamic-component :component="$icon" class="h-4 w-4 shrink-0" />
        @endif

        {{ $slot }}

        @if ($icon && $iconPosition === 'end')
            <x-dynamic-component :component="$icon" class="h-4 w-4 shrink-0" />
        @endif
    </button>
@endif
