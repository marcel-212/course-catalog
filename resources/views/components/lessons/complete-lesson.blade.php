@props(['course', 'lesson', 'isCompleted'])

<div class="border-t border-gray-200 mt-10 pt-6">
    <form action="{{ route('lessons.toggle-complete', [$course, $lesson]) }}"
          method="POST">
        @csrf
        @method('PATCH')

        <input type="hidden"
               name="completed"
               value="{{ $isCompleted ? 0 : 1 }}">

            <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2
                px-5 py-3 rounded-lg font-semibold border-2
                transition-colors duration-200
                {{ $isCompleted
                    ? 'bg-white border-gray-400 text-gray-600 hover:bg-gray-100 active:bg-gray-300'
                    : 'bg-white border-green-600 text-green-700 hover:bg-green-50 active:bg-green-200' }}">
            @if ($isCompleted)
                <x-heroicon-o-arrow-uturn-left class="w-5 h-5" />
                Oznacz jako nieukończone
            @else
                <x-heroicon-s-check-circle class="w-5 h-5" />
                Oznacz jako ukończone
            @endif
        </button>
    </form>
</div>