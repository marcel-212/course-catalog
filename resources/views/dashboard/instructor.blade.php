<x-app-layout>
    <div class="py-8">
        <div class="mx-auto max-w-screen-2xl px-4 sm:px-6 lg:px-8">
            <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Panel prowadzącego</h1>
                    <p class="mt-1 text-sm text-gray-500">Statystyki i postęp w prowadzonych kursach.</p>
                </div>
                @if ($user->isAdmin())
                    <nav class="flex gap-2 rounded-lg bg-gray-100 p-1" aria-label="Widok dashboardu">
                        <a href="{{ route('dashboard', ['view' => 'student']) }}" class="rounded-md px-3 py-2 text-sm font-medium text-gray-600 hover:bg-white">Kursant</a>
                        <span class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-indigo-700 shadow-sm">Prowadzący</span>
                    </nav>
                @endif
            </div>

            @include('dashboard.partials.instructor-statistics', ['instructorStats' => $instructorStats])

            <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6" aria-labelledby="instructor-courses-title">
                <div class="mb-5 flex flex-wrap items-end justify-between gap-2">
                    <div>
                        <h2 id="instructor-courses-title" class="text-lg font-semibold text-gray-800">Prowadzone kursy</h2>
                        <p class="mt-1 text-sm text-gray-500">Procent pokazuje udział zapisanych, którzy ukończyli kurs.</p>
                    </div>
                    <span class="text-sm text-gray-500">{{ $courses->count() }} {{ \App\Services\PolishPlural::format($courses->count(), 'kurs', 'kursy', 'kursów') }}</span>
                </div>

                @if ($courses->isEmpty())
                    <div class="rounded-lg bg-gray-50 px-4 py-8 text-center text-sm text-gray-600">Nie przypisano jeszcze kursów.</div>
                @else
                    <div class="divide-y divide-gray-100">
                        @foreach ($courses as $course)
                            <article class="flex flex-col gap-4 py-5 first:pt-0 last:pb-0 sm:flex-row sm:items-center sm:justify-between">
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                                        <h3 class="font-semibold text-gray-900">{{ $course->title }}</h3>
                                        <span class="text-xs text-gray-500">{{ $course->category?->name }}</span>
                                    </div>
                                    @if ($user->isAdmin())
                                        <p class="mt-1 text-sm text-gray-500">Prowadzący: {{ $course->instructor?->name ?? 'Brak' }}</p>
                                    @endif
                                    <p class="mt-2 text-sm text-gray-600">Ukończyło {{ $course->completed_users_count }} z {{ $course->users_count }} zapisanych</p>
                                    <div class="mt-2 h-2 max-w-2xl overflow-hidden rounded-full bg-gray-100" role="progressbar" aria-label="Ukończenie kursu {{ $course->title }}" aria-valuenow="{{ $course->completion_percentage }}" aria-valuemin="0" aria-valuemax="100">
                                        <div class="h-full rounded-full bg-indigo-600" style="width: {{ $course->completion_percentage }}%"></div>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between gap-4 sm:justify-end">
                                    <span class="text-lg font-bold text-indigo-700">{{ $course->completion_percentage }}%</span>
                                    <a href="{{ route('courses.show', $course) }}" class="inline-flex whitespace-nowrap font-medium text-indigo-700 hover:text-indigo-900">Otwórz kurs <span aria-hidden="true" class="ml-1">→</span></a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
