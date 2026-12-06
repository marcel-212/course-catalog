
@php
    $user = auth()->user();

    $isEnrolled = $user->isAdmin()
        || $user->courses()->where('courses.id', $course->id)->exists();

    $completedLessonIds = $isEnrolled
        ? $user->lessons()
            ->wherePivot('completed', true)
            ->pluck('lessons.id')
            ->map(fn ($id) => (int) $id)
            ->toArray()
        : [];

    $canAccessNext = true;
@endphp

<section class="mt-6 w-full bg-white rounded-xl shadow-sm border border-gray-200 p-6">

    @if (!$isEnrolled)

        {{-- Widok dla osób niezapisanych --}}
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-gray-900">
                Lekcje kursu
            </h2>
        </div>

        <div class="relative overflow-hidden rounded-xl">

            {{-- Przykładowe, fikcyjne lekcje --}}
            <div class="space-y-4 blur-sm select-none pointer-events-none" aria-hidden="true">

                @foreach (['Wprowadzenie do kursu', 'Podstawowe zagadnienia', 'Praktyczne zastosowanie', 'Podsumowanie materiału'] as $index => $title)
                    <div class="py-5 flex items-center gap-4 border-b border-gray-100">
                        <span class="flex items-center justify-center w-9 h-9 rounded-lg bg-indigo-50 text-indigo-700 font-semibold">
                            {{ $index + 1 }}
                        </span>

                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-900">
                                {{ $title }}
                            </h3>

                            <p class="mt-2 text-sm text-gray-500">
                                Materiał lekcji dostępny po zapisaniu na kurs.
                            </p>
                        </div>

                        <div class="h-10 w-32 rounded-lg bg-gray-200"></div>
                    </div>
                @endforeach

            </div>

            {{-- Komunikat na rozmytym panelu --}}
            <div class="absolute inset-0 flex items-center justify-center bg-white/70 p-6">
                <div class="max-w-md text-center">
                    <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-indigo-100 text-indigo-600">
                        <x-heroicon-o-lock-closed class="h-7 w-7" />
                    </div>

                    <h3 class="text-lg font-bold text-gray-900">
                        Lekcje są zablokowane
                    </h3>

                    <p class="mt-2 text-sm text-gray-600">
                        Zapisz się na kurs, aby odblokować wszystkie lekcje i rozpocząć naukę.
                    </p>
                </div>
            </div>

        </div>

    @else

        {{-- Widok dla zapisanych użytkowników --}}
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-gray-900">
                Lekcje kursu
            </h2>

            <span class="text-sm text-gray-500">
                {{ $lessons->count() }}
                {{ $lessons->count() === 1 ? 'lekcja' : 'lekcji' }}
            </span>
        </div>

        @if ($lessons->isEmpty())
            <div class="py-10 text-center">
                <p class="text-gray-500">
                    Ten kurs nie ma jeszcze żadnych lekcji.
                </p>
            </div>
        @else
            <div class="divide-y divide-gray-100">

                @foreach ($lessons as $lesson)

                    @php
                        $isCompleted = in_array(
                            (int) $lesson->id,
                            $completedLessonIds
                        );

                        $isLocked = !$canAccessNext;
                    @endphp

                    <div class="py-5 flex flex-col lg:flex-row lg:items-start gap-4">

                        {{-- Pozycja --}}
                        <div class="flex-shrink-0">
                            <span class="flex items-center justify-center w-9 h-9 rounded-lg
                                {{ $isCompleted
                                    ? 'bg-green-50 text-green-700'
                                    : ($isLocked
                                        ? 'bg-gray-100 text-gray-400'
                                        : 'bg-indigo-50 text-indigo-700') }}
                                font-semibold">
                                {{ $lesson->position }}
                            </span>
                        </div>

                        {{-- Informacje o lekcji --}}
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-gray-900">
                                {{ $lesson->title }}
                            </h3>

                            <p class="mt-2 text-sm text-gray-600 line-clamp-3">
                                {{ \Illuminate\Support\Str::limit(strip_tags($lesson->content), 200) }}
                            </p>

                            <p class="mt-2 text-xs text-gray-500">
                                Przewidywany czas: {{ $lesson->estimated_time }} min
                            </p>
                        </div>

                        {{-- Przyciski użytkownika --}}
                        <div class="flex-shrink-0 lg:w-44">

                            @if ($isLocked)

                                <span class="flex items-center justify-center gap-2 w-full px-3 py-2 rounded-lg bg-gray-100 text-gray-500 text-sm font-medium cursor-not-allowed">
                                    <x-heroicon-o-lock-closed class="w-4 h-4" />
                                    Ukończ poprzednią lekcję
                                </span>

                            @elseif ($isCompleted)

                                <a href="{{ route('lessons.show', [$course, $lesson]) }}"
                                   class="flex items-center justify-center gap-2 w-full px-3 py-2 rounded-lg bg-green-100 text-green-700 hover:bg-green-200 text-sm font-medium transition">
                                    <x-heroicon-s-check-circle class="w-5 h-5" />
                                    Ukończone
                                </a>

                            @else

                                <a href="{{ route('lessons.show', [$course, $lesson]) }}"
                                   class="flex items-center justify-center gap-2 w-full px-3 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 text-sm font-medium transition">
                                    <x-heroicon-o-play-circle class="w-5 h-5" />
                                    Przejdź do lekcji
                                </a>

                            @endif

                        </div>

                        {{-- Akcje administratora --}}
                        @if ($user->isAdmin())
                            <div class="flex flex-row gap-2 lg:flex-col lg:w-32 flex-shrink-0">

                                <x-lessons.create-lesson
                                    :course="$course"
                                    :lesson="$lesson"
                                />

                                @if ($lesson->trashed())
                                    <x-lessons.restore-lesson
                                        :course="$course"
                                        :lesson="$lesson"
                                    />
                                @else
                                    <x-lessons.delete-lesson
                                        :course="$course"
                                        :lesson="$lesson"
                                    />
                                @endif

                                <x-lessons.force-delete-lesson
                                    :course="$course"
                                    :lesson="$lesson"
                                />

                            </div>
                        @endif

                    </div>

                    @php
                        $canAccessNext = $canAccessNext && $isCompleted;
                    @endphp

                @endforeach
            </div>
        @endif
    @endif
</section>
