@php
    $toast = match (true) {
        session()->has('success') => [
            'message' => session('success'),
            'variant' => 'success',
            'classes' => 'border-emerald-200 bg-emerald-50 text-emerald-800',
        ],
        session()->has('error'), $errors->any() => [
            'message' => session('error') ?? 'Formularz zawiera błędy. Sprawdź zaznaczone pola.',
            'variant' => 'danger',
            'classes' => 'border-rose-200 bg-rose-50 text-rose-800',
        ],
        session()->has('warning') => [
            'message' => session('warning'),
            'variant' => 'warning',
            'classes' => 'border-amber-200 bg-amber-50 text-amber-800',
        ],
        default => null,
    };
@endphp

@if ($toast)
    <div
        x-data="{ show: true }"
        x-init="setTimeout(() => show = false, 5000)"
        x-show="show"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="translate-y-2 opacity-0"
        x-transition:enter-end="translate-y-0 opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="translate-y-0 opacity-100"
        x-transition:leave-end="translate-y-2 opacity-0"
        class="fixed right-5 top-5 z-[100] w-full max-w-sm px-4"
        role="status"
        aria-live="polite"
    >
        <div class="flex items-center justify-between gap-3 rounded-xl border p-4 shadow-lg {{ $toast['classes'] }}">
            <p class="min-w-0 flex-1 text-sm font-medium leading-5">
                {{ $toast['message'] }}
            </p>

            <x-ui.button
                type="button"
                :variant="$toast['variant']"
                size="icon"
                x-on:click="show = false"
                aria-label="Zamknij powiadomienie"
                class="h-9 w-9 shrink-0 rounded-md"
            >
                <span aria-hidden="true" class="text-xl leading-none">×</span>
            </x-ui.button>
        </div>
    </div>
@endif
