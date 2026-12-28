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
                        class="h-11 w-full rounded-lg border-gray-300 px-3 text-base shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >
                </div>

                <div class="md:col-span-3">
                    <x-ui.select
                        id="course-category-filter"
                        name="category_id"
                        :options="$categories"
                        value-key="id"
                        label-key="name"
                        :selected="request('category_id')"
                        placeholder="Wszystkie kategorie"
                    />
                </div>

                <div class="md:col-span-3">
                    <x-ui.select
                        id="course-difficulty-filter"
                        name="difficulty"
                        :options="\App\Models\Course::difficultyOptions()"
                        :selected="request('difficulty')"
                        placeholder="Wszystkie poziomy"
                    />
                </div>

                <div class="md:col-span-2">
                    <x-ui.button type="submit" variant="primary" size="md" class="w-full">
                        Szukaj
                    </x-ui.button>
                </div>

            </div>

        </form>
