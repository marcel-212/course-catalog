
<x-app-layout>
    <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        @if(auth()->user()->courses()->where('courses.id', $course->id)->exists())
            <x-courses.progress :course="$course" />
        @endif

        <div class="flex flex-col lg:flex-row gap-6">
            {{-- Informacje o kursie --}}
            <div class="w-full {{ auth()->user()->isAdmin() ? 'lg:w-2/3' : 'w-full' }} bg-white rounded-xl shadow-sm border border-gray-200 p-6 md:p-8">

                <div class="flex justify-between align-items-center gap-1.5">
                        
                    {{-- Kategoria i poziom trudności --}}
                    <div class="flex flex-wrap items-center gap-3 mb-5">
                        @if($course->trashed())
                            <span class="px-3 py-1 text-sm rounded-full bg-orange-100 text-orange-700">
                                zarchiwizowany
                            </span>
                        @endif
                        <span class="px-3 py-1 text-sm rounded-full bg-indigo-100 text-indigo-700">
                            {{ $course->category->name }}
                        </span>

                        <span class="px-3 py-1 text-sm rounded-full bg-gray-100 text-gray-700">
                            {{ $course->getDifficultyLabel() }}
                        </span>
                    </div>
                    <div>
                        <x-certificates.course :course="$course" />
                    </div>

                </div>

                {{-- Tytuł i opis --}}
                <h1 class="text-3xl font-bold text-gray-900 mb-4">
                    {{ $course->title }}
                </h1>

                <p class="text-gray-600 leading-relaxed whitespace-pre-line">
                    {{ $course->description }}
                </p>

                {{-- Statystyki --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-8">

                    <div class="bg-gray-50 rounded-lg p-5">
                        <p class="text-sm text-gray-500 mb-1">
                            Liczba lekcji
                        </p>

                        <p class="text-2xl font-semibold text-gray-900">
                            {{ $course->lessons_count }}
                        </p>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-5">
                        <p class="text-sm text-gray-500 mb-1">
                            Szacowany czas trwania
                        </p>

                        @php
                            $minutes = $course->lessons_sum_estimated_time ?? 0;
                        @endphp

                        <p class="text-2xl font-semibold text-gray-900">
                            @if ($minutes > 0)
                                @if (intdiv($minutes, 60) > 0)
                                    {{ intdiv($minutes, 60) }} godz.
                                @endif

                                @if ($minutes % 60 > 0)
                                    {{ $minutes % 60 }} min
                                @endif
                            @else
                                Brak danych
                            @endif
                        </p>
                    </div>

                </div>

                {{-- Powrót --}}
                <div class="mt-8 flex justify-between items-center">
                    <a href="{{ route('courses.index') }}"
                       class="inline-flex items-center px-5 py-2.5 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium transition">
                        Wróć do kursów
                    </a>
                    @if (!auth()->user()->isAdmin())
                        <x-courses.enroll :course="$course"/>
                    @endif
                </div>

            </div>

            {{-- Zarządzanie kursem --}}
            @if(auth()->user()->isAdmin())
            <aside class="w-full lg:w-1/3">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">
                        Zarządzanie kursem
                    </h2>

                    <div class="flex flex-col gap-3">
    
                        {{-- Edycja --}}
                        @if (!$course->trashed())
                            <x-courses.create-course
                                :categories="$categories"
                                :course="$course"
                            />

                            {{-- Dodaj lekcje --}}
                            <x-lessons.create-lesson :course="$course" />

                            {{-- Dodaj egzamin --}}
                            <x-exams.create-exam :course="$course" />
                        @endif

                        {{-- Archiwizacja --}}
                        @if (!$course->trashed())
                            {{-- Archiwizacja --}}
                            <x-courses.delete-course :course="$course" />
                        @else
                            {{-- Przywracanie --}}
                            <x-courses.restore-course :course="$course" />
                        @endif

                        {{-- Trwałe usunięcie --}}
                        <x-courses.force-delete-course :course="$course" />
                    </div>
                </div>
            </aside>
            @endif
        </div>

        {{-- Sekcja egzaminów --}}
        <x-courses.list-exams
            :course="$course"
            :exams="$course->exams"
        />

        {{-- Sekcja lekcji --}}
        <x-courses.lesson-list 
            :lessons="$course->lessons"
            :course="$course"
        />
    </div>

</x-app-layout>
