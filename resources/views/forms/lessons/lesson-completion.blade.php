<div class="border-t border-gray-200 mt-10 pt-6">
    <form action="{{ route('lessons.toggle-complete', [$course, $lesson]) }}"
          method="POST">
        @csrf
        @method('PATCH')

        <input type="hidden"
               name="completed"
               value="{{ $isCompleted ? 0 : 1 }}">

            <x-ui.button
                type="submit"
                :variant="$isCompleted ? 'secondary' : 'success'"
                :icon="$isCompleted ? 'heroicon-o-arrow-uturn-left' : 'heroicon-s-check-circle'"
            >
            @if ($isCompleted)
                Oznacz jako nieukończone
            @else
                Oznacz jako ukończone
            @endif
            </x-ui.button>
    </form>
</div>
