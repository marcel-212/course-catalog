
@php
    $user = auth()->user();
    $canManageCourse = $user->can('manageContent', $course);

    $isEnrolled = $canManageCourse
        || $user->courses()->where('courses.id', $course->id)->exists();

    $completedLessonIds = $isEnrolled
        ? $user->lessons()
            ->wherePivot('completed', true)
            ->pluck('lessons.id')
            ->map(fn ($id) => (int) $id)
            ->toArray()
        : [];

@endphp

<section class="mt-6 w-full bg-white rounded-xl shadow-sm border border-gray-200 p-6">

    @if (!$isEnrolled)

        {{-- Widok dla osób niezapisanych --}}
        <x-courses.lessons-skeleton-loading />

    @else

        {{-- Widok dla zapisanych użytkowników --}}
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-gray-900">
                Lekcje
            </h2>

            <span class="text-sm text-gray-500">
                {{ $lessons->count() }}
                {{ \App\Services\PolishPlural::format($lessons->count(), 'lekcja', 'lekcje', 'lekcji') }}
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

                @php
                    $requiredLessonIds = $course->requiredLessons()
                        ->pluck('lessons.id')
                        ->map(fn ($id) => (int) $id)
                        ->toArray();
                @endphp

                @foreach ($lessons as $lesson)

                    @php
                        $isCompleted = in_array(
                            (int) $lesson->id,
                            $completedLessonIds
                        );

                        $isArchived = $canManageCourse && $lesson->trashed();
                    @endphp

                    <div class="py-5 flex flex-col lg:flex-row lg:items-start gap-4">

                        {{-- Pozycja --}}
                        <div class="flex-shrink-0 {{ $isArchived ? 'opacity-50 grayscale' : '' }}">
                            <span class="flex items-center justify-center w-9 h-9 rounded-lg
                                {{ $isCompleted
                                    ? 'bg-green-50 text-green-700'
                                    : 'bg-indigo-50 text-indigo-700' }}
                                font-semibold">
                                {{ $loop->iteration }}
                            </span>
                        </div>

                        {{-- Informacje o lekcji --}}
                        <div class="flex-1 min-w-0 {{ $isArchived ? 'opacity-50 grayscale' : '' }}">
                            <h3 class="font-semibold text-gray-900 flex items-center gap-2 flex-wrap">
                                {{ $lesson->title }}

                                @if (in_array((int) $lesson->id, $requiredLessonIds))
                                    <span
                                        class="inline-flex items-center gap-1 text-xs font-medium px-2 py-1 rounded bg-amber-50 text-amber-700"
                                        title="Ta lekcja jest wymagana do ukończenia kursu"
                                    >
                                        <x-heroicon-o-academic-cap class="w-4 h-4" />
                                        Wymagana do certyfikatu
                                    </span>
                                @endif

                                @if ($isArchived)
                                    <span class="text-xs font-medium px-2 py-1 rounded bg-gray-200 text-gray-600">
                                        Zarchiwizowana
                                    </span>
                                @endif
                            </h3>

                            <p class="mt-2 text-sm text-gray-600 line-clamp-3">
                                {{ \Illuminate\Support\Str::limit(strip_tags($lesson->content), 200) }}
                            </p>

                            <p class="mt-2 text-xs text-gray-500">
                                Przewidywany czas: {{ $lesson->estimated_time }} min
                            </p>
                        </div>

                        {{-- Przyciski użytkownika --}}
                        <x-courses.lessons-user-actions
                            :course="$course"
                            :lesson="$lesson"
                            :is-completed="$isCompleted"
                            :is-locked="false"
                            :is-admin="$canManageCourse"
                        />

                        {{-- Akcje administratora --}}
                        @if ($canManageCourse)
                            <div class="flex flex-row gap-2 lg:flex-col lg:w-32 flex-shrink-0">

                                @include('forms.lessons.lesson-form', [
                                    'course' => $course,
                                    'lesson' => $lesson,
                                ])

                                @if ($lesson->trashed())
                                    @include('forms.lessons.lesson-restore', [
                                        'course' => $course,
                                        'lesson' => $lesson,
                                    ])
                                @else
                                    @include('forms.lessons.lesson-delete', [
                                        'course' => $course,
                                        'lesson' => $lesson,
                                    ])
                                @endif

                                @include('forms.lessons.lesson-force-delete', [
                                    'course' => $course,
                                    'lesson' => $lesson,
                                ])

                            </div>
                        @endif

                    </div>
                @endforeach
            </div>
        @endif
    @endif
</section>
