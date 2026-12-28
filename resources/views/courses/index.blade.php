<x-app-layout>

    <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        {{-- Nagłówek --}}
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">
                    Katalog kursów
                </h1>

                <p class="mt-2 text-gray-500">
                    Znajdź interesujący Cię kurs i rozwijaj swoje umiejętności.
                </p>
            </div>
            @if(auth()->user()->isAdmin())
                @include('forms.courses.course-form', ['categories' => $categories])
            @endif
        </div>

        {{-- Wyszukiwarka --}}
        @include('forms.courses.course-filters')

        {{-- Lista kursów --}}
        <div id="courses-container"
             class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

            @include('courses.partials.course-cards')

            <x-courses.course-skeleton />

        </div>

        {{-- Lazy loading --}}
        @if($courses->hasMorePages())
            <div
                id="loading-trigger"
                data-url="{{ route('courses.loadMore') }}"
                data-next-page="{{ $courses->currentPage() + 1 }}"
                data-has-more="1"
                class="mt-10 flex justify-center py-6"
            >
                <span id="loading-text" class="text-gray-500">
                    Przewiń, aby załadować więcej kursów...
                </span>
            </div>
        @endif
        <div id="no-more-courses"
             class="hidden mt-10 text-center text-gray-500">
            To już wszystkie kursy.
        </div>

    </div>

    @vite('resources/js/courses.js')
</x-app-layout>
