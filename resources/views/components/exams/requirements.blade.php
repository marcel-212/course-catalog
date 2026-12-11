@props([
    'isLocked',
    'requiredLessonsCompleted',
    'requiredExamsCompleted',
])

@if ($isLocked)
    <div class="mt-3 text-sm text-gray-500">
        @if (!$requiredLessonsCompleted)
            <p>Wymagane ukończenie wcześniejszych lekcji.</p>
        @endif

        @if (!$requiredExamsCompleted)
            <p>Wymagane zdanie wcześniejszych egzaminów.</p>
        @endif
    </div>
@endif