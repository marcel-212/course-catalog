
@forelse($courses as $course)

    @php
        $totalMinutes = (int) ($course->lessons_sum_estimated_time ?? 0);

        $hours = intdiv($totalMinutes, 60);
        $minutes = $totalMinutes % 60;

        $duration = '';

        if ($hours > 0) {
            $duration .= $hours . ' godz.';
        }

        if ($minutes > 0) {
            $duration .= ($duration ? ' ' : '') . $minutes . ' min';
        }

        if ($duration === '') {
            $duration = 'Brak danych';
        }
    @endphp

    <div class="course-card group flex flex-col rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition duration-200 hover:border-indigo-400 hover:shadow-lg">

        {{-- Tytuł --}}
        <h2 class="mb-3 text-xl font-bold text-gray-900">
            {{ $course->title }}
        </h2>

        {{-- Kategoria --}}
        <div class="mb-4">
            
            @if ($course->trashed())
                <span class="px-3 mr-1 py-1 text-sm inline-flex rounded-full font-medium bg-amber-100 text-amber-800">
                    Zarchiwizowany
                </span>
            @endif
            <span class="inline-flex rounded-full bg-indigo-50 px-3 py-1 text-sm font-medium text-indigo-700">
                {{ $course->category->name }}
            </span>            
        </div>

        {{-- Statystyki --}}
        <div class="mb-6 flex flex-wrap items-center gap-x-4 gap-y-3 border-t border-gray-100 pt-4 text-sm text-gray-500">
            {{-- Liczba lekcji --}}
            <div class="flex items-center gap-1.5" title="Liczba lekcji">
                <svg class="h-5 w-5" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="1.8"
                          d="M12 6.5c-2.5-2-6-2-9-1v13c3-1 6.5-1 9 1m0-13c2.5-2 6-2 9-1v13c-3-1-6.5-1-9 1m0-13v13"/>
                </svg>

                <span>{{ $course->lessons_count }}</span>
            </div>

            {{-- Poziom --}}
            <div class="flex items-center gap-1.5" title="Poziom trudności">
                <svg class="h-5 w-5" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="1.8"
                          d="M4 19V10m5 9V5m5 14v-7m5 7V3"/>
                </svg>

                <span>{{ $course->getDifficultyLabel() }}</span>
            </div>

            {{-- Czas --}}
            <div class="flex items-center gap-1.5" title="Szacowany czas ukończenia">
                <svg class="h-5 w-5" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="9"
                            stroke-width="1.8"/>
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="1.8"
                          d="M12 7v5l3 2"/>
                </svg>

                <span>{{ $duration }}</span>
            </div>
        </div>

        {{-- Opis --}}
        <p class="mb-6 text-sm leading-6 text-gray-600">
            {{ Str::limit($course->description, 140) }}
        </p>

        {{-- Przycisk --}}
        <div class="mt-auto">
            <a href="{{ route('courses.show', $course) }}"
               class="block rounded-xl bg-gray-100 px-4 py-3 text-center font-semibold text-gray-700 transition group-hover:bg-indigo-600 group-hover:text-white">
                Przejdź do kursu
            </a>
        </div>

    </div>

@empty

    <div class="col-span-full rounded-xl border border-gray-200 bg-white p-10 text-center">
        <h3 class="text-lg font-semibold text-gray-800">
            Nie znaleziono kursów
        </h3>

        <p class="mt-2 text-gray-500">
            Spróbuj zmienić frazę wyszukiwania lub filtry.
        </p>
    </div>

@endforelse
