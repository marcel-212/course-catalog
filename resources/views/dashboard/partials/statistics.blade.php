<div>
    <!-- It always seems impossible until it is done. - Nelson Mandela -->
</div>
<section class="mb-6 rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6" aria-labelledby="dashboard-statistics-title">
    <div class="mb-5 flex flex-wrap items-end justify-between gap-2">
        <div>
            <h2 id="dashboard-statistics-title" class="text-lg font-semibold text-gray-800">
                Twoje statystyki
            </h2>
            <p class="mt-1 text-sm text-gray-500">Postęp w zapisanych kursach</p>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <article class="rounded-lg border border-gray-100 bg-gray-50 p-4">
            <p class="text-sm font-medium text-gray-500">Ukończone kursy</p>
            <p class="mt-2 text-2xl font-bold text-gray-900">
                {{ $dashboardStats['completed_courses'] }} {{ \App\Services\PolishPlural::format($dashboardStats['completed_courses'], 'kurs', 'kursy', 'kursów') }}
                <span class="text-base font-medium text-gray-500">/ {{ $dashboardStats['total_courses'] }} {{ \App\Services\PolishPlural::format($dashboardStats['total_courses'], 'kurs', 'kursy', 'kursów') }}</span>
            </p>
            <div class="mt-3 h-2 overflow-hidden rounded-full bg-gray-200" role="progressbar" aria-label="Postęp ukończenia kursów" aria-valuenow="{{ $dashboardStats['course_completion_percentage'] }}" aria-valuemin="0" aria-valuemax="100">
                <div class="h-full rounded-full bg-green-500" style="width: {{ $dashboardStats['course_completion_percentage'] }}%"></div>
            </div>
            <p class="mt-1 text-right text-xs text-gray-500">{{ $dashboardStats['course_completion_percentage'] }}%</p>
        </article>

        <article class="rounded-lg border border-gray-100 bg-gray-50 p-4">
            <p class="text-sm font-medium text-gray-500">Ukończone lekcje</p>
            <p class="mt-2 text-2xl font-bold text-gray-900">
                {{ $dashboardStats['completed_lessons'] }} {{ \App\Services\PolishPlural::format($dashboardStats['completed_lessons'], 'lekcja', 'lekcje', 'lekcji') }}
                <span class="text-base font-medium text-gray-500">/ {{ $dashboardStats['total_lessons'] }} {{ \App\Services\PolishPlural::format($dashboardStats['total_lessons'], 'lekcja', 'lekcje', 'lekcji') }}</span>
            </p>
            <div class="mt-3 h-2 overflow-hidden rounded-full bg-gray-200" role="progressbar" aria-label="Postęp ukończenia lekcji" aria-valuenow="{{ $dashboardStats['lesson_completion_percentage'] }}" aria-valuemin="0" aria-valuemax="100">
                <div class="h-full rounded-full bg-indigo-500" style="width: {{ $dashboardStats['lesson_completion_percentage'] }}%"></div>
            </div>
            <p class="mt-1 text-right text-xs text-gray-500">{{ $dashboardStats['lesson_completion_percentage'] }}%</p>
        </article>

        <article class="rounded-lg border border-gray-100 bg-gray-50 p-4">
            <p class="text-sm font-medium text-gray-500">Zaliczone egzaminy</p>
            <p class="mt-2 text-2xl font-bold text-gray-900">
                {{ $dashboardStats['passed_exams'] }} {{ \App\Services\PolishPlural::format($dashboardStats['passed_exams'], 'egzamin', 'egzaminy', 'egzaminów') }}
                <span class="text-base font-medium text-gray-500">/ {{ $dashboardStats['total_exams'] }} {{ \App\Services\PolishPlural::format($dashboardStats['total_exams'], 'egzamin', 'egzaminy', 'egzaminów') }}</span>
            </p>
            <div class="mt-3 h-2 overflow-hidden rounded-full bg-gray-200" role="progressbar" aria-label="Postęp zaliczenia egzaminów" aria-valuenow="{{ $dashboardStats['exam_completion_percentage'] }}" aria-valuemin="0" aria-valuemax="100">
                <div class="h-full rounded-full bg-amber-500" style="width: {{ $dashboardStats['exam_completion_percentage'] }}%"></div>
            </div>
            <p class="mt-1 text-right text-xs text-gray-500">{{ $dashboardStats['exam_completion_percentage'] }}%</p>
        </article>

        <article class="rounded-lg border border-gray-100 bg-gray-50 p-4">
            <p class="text-sm font-medium text-gray-500">Średni wynik egzaminów</p>
            <p class="mt-2 text-2xl font-bold text-gray-900">
                {{ $dashboardStats['average_exam_percentage'] !== null ? $dashboardStats['average_exam_percentage'].'%' : '—' }}
            </p>
            <p class="mt-3 text-sm text-gray-500">
                @if ($dashboardStats['average_exam_percentage'] !== null)
                    Średnia z ostatnich zaliczonych podejść
                @else
                    Zdaj egzamin, aby zobaczyć wynik
                @endif
            </p>
        </article>
    </div>

    <div class="mt-5 rounded-lg border border-gray-100 p-4">
        <div class="mb-3 flex items-center justify-between gap-3">
            <h3 class="text-sm font-semibold text-gray-800">Poziomy zapisanych kursów</h3>
            <span class="text-xs text-gray-500">{{ $dashboardStats['total_courses'] }} {{ \App\Services\PolishPlural::format($dashboardStats['total_courses'], 'kurs', 'kursy', 'kursów') }}</span>
        </div>

        <div class="grid grid-cols-1 gap-x-6 gap-y-3 sm:grid-cols-2">
            @foreach ($courseLevelStats as $level)
                @php
                    $levelPercentage = $dashboardStats['total_courses'] > 0
                        ? (int) round(($level['count'] / $dashboardStats['total_courses']) * 100)
                        : 0;
                @endphp

                <div>
                    <div class="mb-1 flex justify-between gap-3 text-xs">
                        <span class="text-gray-600">{{ $level['label'] }}</span>
                        <span class="font-medium text-gray-700">{{ $level['count'] }}</span>
                    </div>
                    <div class="h-2 overflow-hidden rounded-full bg-gray-100" role="img" aria-label="{{ $level['label'] }}: {{ $level['count'] }} {{ \App\Services\PolishPlural::format($level['count'], 'kurs', 'kursy', 'kursów') }}">
                        <div class="h-full rounded-full bg-sky-500" style="width: {{ $levelPercentage }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
