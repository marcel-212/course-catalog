
<x-app-layout>
    @php
        $currentIndex = $course->lessons->search(
            fn ($item) => $item->id === $lesson->id
        );

        $previousLesson = $currentIndex > 0
            ? $course->lessons[$currentIndex - 1]
            : null;

        $nextLesson = $currentIndex < $course->lessons->count() - 1
            ? $course->lessons[$currentIndex + 1]
            : null;

        $isCompleted = in_array($lesson->id, $completedLessons);
        $completedCount = count($completedLessons);
        $totalLessons = $course->lessons->count();

        $progress = $totalLessons > 0
            ? round(($completedCount / $totalLessons) * 100)
            : 0;
    @endphp

    <div class="min-h-screen bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 py-6">

            {{-- Nagłówek kursu i postęp --}}
            <div class="mb-6 bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3">
                    <div>
                        <a href="{{ route('courses.show', $course) }}"
                           class="text-sm text-indigo-600 hover:text-indigo-800">
                            ← Powrót do kursu
                        </a>

                        <h1 class="text-xl font-bold text-gray-900 mt-1">
                            {{ $course->title }}
                        </h1>
                    </div>

                    <span class="text-sm font-semibold text-gray-600">
                        {{ $progress }}% ukończono
                    </span>
                </div>

                <div class="w-full bg-gray-200 rounded-full h-2.5">
                    <div class="bg-indigo-600 h-2.5 rounded-full transition-all"
                         style="width: {{ $progress }}%">
                    </div>
                </div>

                <p class="text-xs text-gray-500 mt-2">
                    Ukończono {{ $completedCount }} z {{ $totalLessons }} lekcji
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                {{-- Lewy panel: lista lekcji --}}
                <aside class="lg:col-span-4">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

                        <div class="p-5 border-b border-gray-200">
                            <h2 class="font-bold text-gray-900">
                                Zawartość kursu
                            </h2>

                            <p class="text-sm text-gray-500 mt-1">
                                {{ $totalLessons }} lekcji
                            </p>
                        </div>

                        <div class="divide-y divide-gray-100">
                            @foreach ($course->lessons as $index => $item)
                                @php
                                    $itemCompleted = in_array($item->id, $completedLessons);
                                    $isCurrent = $item->id === $lesson->id;
                                @endphp

                                <a href="{{ route('lessons.show', [$course, $item]) }}"
                                   class="flex items-start gap-3 p-4 transition
                                   {{ $isCurrent
                                       ? 'bg-indigo-50 border-l-4 border-indigo-600'
                                       : 'hover:bg-gray-50 border-l-4 border-transparent' }}">

                                    <div class="shrink-0 mt-0.5">
                                        @if ($itemCompleted)
                                            <x-heroicon-s-check-circle class="w-6 h-6 text-green-600" />
                                        @else
                                            <x-heroicon-o-play-circle class="w-6 h-6 text-gray-400" />
                                        @endif
                                    </div>

                                    <div class="min-w-0">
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

                {{-- Prawy panel: treść lekcji --}}
                <main class="lg:col-span-8">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

                        <div class="p-6 sm:p-8">

                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
                                <span class="text-sm text-gray-500">
                                    Lekcja {{ $currentIndex + 1 }} z {{ $totalLessons }}
                                </span>

                                @if ($isCompleted)
                                    <span class="inline-flex items-center gap-2 text-sm text-green-700 bg-green-50 px-3 py-1.5 rounded-full">
                                        <x-heroicon-s-check-circle class="w-5 h-5" />
                                        Ukończono
                                    </span>
                                @endif
                            </div>

                            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-4">
                                {{ $lesson->title }}
                            </h2>

                            <div class="flex flex-wrap gap-4 text-sm text-gray-500 mb-8">
                                <span class="inline-flex items-center gap-1">
                                    <x-heroicon-o-clock class="w-4 h-4" />
                                    {{ $lesson->estimated_time }} min
                                </span>
                            </div>

                            {{-- Treść lekcji --}}
                            <article class="prose prose-indigo max-w-none text-gray-700">
                                {!! $lesson->content !!}
                            </article>

                            <div class="border-t border-gray-200 mt-10 pt-6">

                                {{-- Oznaczanie ukończenia --}}
                                <form action="{{ route('lessons.toggle-complete', [$course, $lesson]) }}"
                                      method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <input type="hidden"
                                           name="completed"
                                           value="{{ $isCompleted ? 0 : 1 }}">

                                    <button type="submit"
                                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-3 rounded-lg font-medium text-white transition
                                            {{ $isCompleted
                                                ? 'bg-gray-600 hover:bg-gray-700'
                                                : 'bg-green-600 hover:bg-green-700' }}">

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
                        </div>

                        {{-- Nawigacja między lekcjami --}}
                        <div class="bg-gray-50 border-t border-gray-200 p-5 flex items-center justify-between gap-4">

                            <div>
                                @if ($previousLesson)
                                    <a href="{{ route('lessons.show', [$course, $previousLesson]) }}"
                                       class="inline-flex flex-col text-left">
                                        <span class="text-xs text-gray-500">Poprzednia lekcja</span>
                                        <span class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                                            ← {{ $previousLesson->title }}
                                        </span>
                                    </a>
                                @endif
                            </div>

                            <div>
                                @if ($nextLesson)
                                    <a href="{{ route('lessons.show', [$course, $nextLesson]) }}"
                                       class="inline-flex flex-col text-right">
                                        <span class="text-xs text-gray-500">Następna lekcja</span>
                                        <span class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                                            {{ $nextLesson->title }} →
                                        </span>
                                    </a>
                                @else
                                    <span class="text-sm text-green-700 font-medium">
                                        Ostatnia lekcja
                                    </span>
                                @endif
                            </div>

                        </div>
                    </div>
                </main>
            </div>
        </div>
    </div>
</x-app-layout>
