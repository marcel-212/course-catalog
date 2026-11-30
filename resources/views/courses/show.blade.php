
<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 py-8">

        <div class="flex flex-col lg:flex-row gap-6">

            {{-- Informacje o kursie --}}
            <div class="w-full lg:w-2/3 bg-white rounded-xl shadow-sm border border-gray-200 p-6 md:p-8">

                {{-- Kategoria i poziom trudności --}}
                <div class="flex flex-wrap items-center gap-3 mb-5">
                    <span class="px-3 py-1 text-sm rounded-full bg-indigo-100 text-indigo-700">
                        {{ $course->category->name }}
                    </span>

                    <span class="px-3 py-1 text-sm rounded-full bg-gray-100 text-gray-700">
                        {{ $course->getDifficultyLabel() }}
                    </span>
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
                <div class="mt-8">
                    <a href="{{ route('courses.index') }}"
                       class="inline-flex items-center px-5 py-2.5 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium transition">
                        Wróć do kursów
                    </a>
                </div>

            </div>

            {{-- Zarządzanie kursem --}}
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
                        @endif

                        {{-- Archiwizacja --}}
                        @if (!$course->trashed())
                            {{-- Archiwizacja --}}
                            <form
                                action="{{ route('courses.destroy', $course) }}"
                                method="POST"
                                onsubmit="return confirm('Czy na pewno chcesz zarchiwizować ten kurs?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="w-full px-4 py-2.5 rounded-lg bg-amber-100 hover:bg-amber-200 text-amber-800 font-medium transition"
                                >
                                    Archiwizuj kurs
                                </button>
                            </form>
                        @else
                            {{-- Przywracanie --}}
                            <form
                                action="{{ route('courses.restore', $course) }}"
                                method="POST"
                                onsubmit="return confirm('Czy na pewno chcesz przywrócić ten kurs?')"
                            >
                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    class="w-full px-4 py-2.5 rounded-lg bg-green-100 hover:bg-green-200 text-green-800 font-medium transition"
                                >
                                    Przywróć kurs
                                </button>
                            </form>
                        @endif

                        {{-- Trwałe usunięcie --}}
                        <form
                            action="{{ route('courses.forceDestroy', $course->id) }}"
                            method="POST"
                            onsubmit="return confirm('UWAGA! Kurs zostanie trwale usunięty. Tej operacji nie można cofnąć. Czy kontynuować?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="w-full px-4 py-2.5 rounded-lg bg-red-100 hover:bg-red-200 text-red-700 font-medium transition"
                            >
                                Usuń trwale
                            </button>
                        </form>

                    </div>
                </div>
            </aside>

        </div>

    </div>

    @vite('resources/js/courses.js')
</x-app-layout>
