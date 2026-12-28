<section class="mb-6 rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6" aria-labelledby="instructor-statistics-title">
    <div class="mb-5">
        <h2 id="instructor-statistics-title" class="text-lg font-semibold text-gray-800">Statystyki kursów</h2>
        <p class="mt-1 text-sm text-gray-500">Zbiorczy postęp kursantów we wszystkich prowadzonych kursach.</p>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <article class="rounded-lg border border-gray-100 bg-gray-50 p-4">
            <p class="text-sm font-medium text-gray-500">Prowadzone kursy</p>
            <p class="mt-2 text-2xl font-bold text-gray-900">{{ $instructorStats['courses'] }}</p>
        </article>

        <article class="rounded-lg border border-gray-100 bg-gray-50 p-4">
            <p class="text-sm font-medium text-gray-500">Zapisy na kursy</p>
            <p class="mt-2 text-2xl font-bold text-gray-900">{{ $instructorStats['enrollments'] }}</p>
        </article>

        <article class="rounded-lg border border-gray-100 bg-gray-50 p-4">
            <p class="text-sm font-medium text-gray-500">Ukończenia kursów</p>
            <p class="mt-2 text-2xl font-bold text-gray-900">{{ $instructorStats['completed_enrollments'] }} <span class="text-base font-medium text-gray-500">/ {{ $instructorStats['enrollments'] }}</span></p>
        </article>

        <article class="rounded-lg border border-gray-100 bg-gray-50 p-4">
            <p class="text-sm font-medium text-gray-500">Średni postęp</p>
            <p class="mt-2 text-2xl font-bold text-gray-900">{{ $instructorStats['completion_percentage'] }}%</p>
            <div class="mt-3 h-2 overflow-hidden rounded-full bg-gray-200" role="progressbar" aria-label="Średni postęp kursów" aria-valuenow="{{ $instructorStats['completion_percentage'] }}" aria-valuemin="0" aria-valuemax="100">
                <div class="h-full rounded-full bg-indigo-500" style="width: {{ $instructorStats['completion_percentage'] }}%"></div>
            </div>
        </article>
    </div>
</section>
