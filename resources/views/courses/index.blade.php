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
                <x-courses.create-course :categories="$categories"/>
            @endif
        </div>

        {{-- Wyszukiwarka --}}
        <form action="{{ route('courses.index') }}"
              method="GET"
              class="mb-10">

            <div class="grid grid-cols-1 md:grid-cols-12 gap-4">

                <div class="md:col-span-4">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Szukaj kursu..."
                        class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >
                </div>

                <div class="md:col-span-3">
                    <select
                        name="category_id"
                        class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >
                        <option value="">Wszystkie kategorie</option>

                        @foreach($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                @selected(request('category_id') == $category->id)
                            >
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-3">
                    <select
                        name="difficulty"
                        class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >
                        <option value="">Wszystkie poziomy</option>

                        @foreach(\App\Models\Course::difficultyOptions() as $value => $label)
                            <option
                                value="{{ $value }}"
                                @selected(request('difficulty') === $value)
                            >
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <button
                        type="submit"
                        class="w-full h-full min-h-11 rounded-xl bg-indigo-600 px-5 py-2.5 font-semibold text-white hover:bg-indigo-700 transition"
                    >
                        Szukaj
                    </button>
                </div>

            </div>

        </form>

        {{-- Lista kursów --}}
        <div id="courses-container"
             class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

            @include('courses.cards')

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
