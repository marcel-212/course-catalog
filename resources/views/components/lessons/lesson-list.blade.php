@php
    use App\Services\PolishPlural
@endphp
@props(['course', 'lesson', 'completedLessons'])

@php
    $completedLessons = collect($completedLessons)->map(fn ($id) => (int) $id);
@endphp

<aside class="lg:col-span-4">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

        <div class="p-5 border-b border-gray-200">
            <h2 class="font-bold text-gray-900">
                Zawartość kursu
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                {{ $course->lessons->count() }}
                {{ PolishPlural::format($course->lessons->count(), 'lekcja', 'lekcje', 'lekcji') }}
            </p>
        </div>

        <div class="divide-y divide-gray-100">
            @foreach ($course->lessons as $index => $item)
                @php
                    $itemCompleted = $completedLessons->contains((int) $item->id);
                    $isCurrent = (int) $item->id === (int) $lesson->id;
                @endphp

                <a href="{{ route('lessons.show', [$course, $item]) }}"
                    class="flex items-start gap-3 p-4 transition border-l-4
                    {{ $isCurrent
                        ? '!border-l-indigo-600 bg-indigo-50'
                        : '!border-l-gray-300 hover:bg-gray-50' }}">
                        
                    <div class="shrink-0 mt-0.5">
                        @if ($itemCompleted)
                            <x-heroicon-s-check-circle class="w-6 h-6 text-green-600" />
                        @else
                            <x-heroicon-o-play-circle class="w-6 h-6 text-gray-400" />
                        @endif
                    </div>

                    <div class="min-w-0">
                        @if ($course->requiredLessons->contains('id', $item->id))
                            <p class="inline-flex items-center gap-1 text-xs font-medium px-2 py-1 rounded bg-amber-50 text-amber-700">
                                <x-heroicon-o-academic-cap class="w-4 h-4" />
                                Wymagana do certyfikatu
                            </p>
                        @endif

                        <p class="text-xs text-gray-400 mb-1">
                            Lekcja {{ $index + 1 }}
                        </p>

                        <p class="text-sm font-medium
                            {{ $isCurrent ? 'text-indigo-700' : 'text-gray-800' }}">
                            {{ $item->title }}
                        </p>

                        @if ($itemCompleted)
                            <span class="text-xs text-green-600 mt-1 inline-block">
                                Ukończono
                            </span>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</aside>