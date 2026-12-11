@props(['isCompleted', 'isLocked'])

<span class="flex-shrink-0">
    @if ($isCompleted)
        <x-heroicon-s-check-circle class="w-6 h-6 text-green-600" />
    @elseif ($isLocked)
        <x-heroicon-s-lock-closed class="w-6 h-6 text-gray-400" />
    @else
        <x-heroicon-s-academic-cap class="w-6 h-6 text-indigo-600" />
    @endif
</span>