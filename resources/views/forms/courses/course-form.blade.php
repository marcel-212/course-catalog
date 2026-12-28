@php 
    $course = $course ?? null;
    $isEditing = $course !== null;
    $buttonSize = $buttonSize ?? 'md';

    $formAction = $isEditing ? route('courses.update', $course) : route('courses.store');
@endphp

<div>
    <x-ui.button
        variant="secondary"
        :size="$buttonSize"
        type="button"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'create-course')"
        class="w-full"
    >
        {{ $isEditing ? 'Edytuj kurs' : 'Dodaj kurs' }}
    </x-ui.button>
    
    <x-ui.modal name="create-course" focusable :show="$errors->any()">
        <div class="p-6">
            <div class="mb-6 flex items-center justify-between">
                <h2 class="text-2xl font-bold text-gray-900">
                    Utwórz nowy kurs
                </h2>
            </div>

            <form action="{{ $formAction }}" method="POST" novalidate>
                @csrf
                @if($isEditing)
                    @method('PUT')
                @endif

                <div class="space-y-5">

                    {{-- Tytuł --}}
                    <div>
                        <label for="course-title"
                                class="mb-2 block text-sm font-medium text-gray-700">
                            Tytuł kursu
                        </label>

                        <input
                            type="text"
                            id="course-title"
                            name="title"
                            value="{{ old('title', $course?->title) }}"
                            maxlength="150"
                            placeholder="Np. Podstawy języka C#"
                            @class([
                                'w-full rounded-xl shadow-sm focus:ring-indigo-500',
                                'border-red-500 focus:border-red-500' => $errors->has('title'),
                                'border-gray-300 focus:border-indigo-500' => !$errors->has('title'),
                            ])
                        >

                        @error('title')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Opis --}}
                    <div>
                        <label for="course-description"
                                class="mb-2 block text-sm font-medium text-gray-700">
                            Opis kursu
                        </label>

                        <textarea
                            id="course-description"
                            name="description"
                            rows="4"
                            placeholder="Opisz, czego uczestnik nauczy się na kursie..."
                            @class([
                                'w-full rounded-xl shadow-sm focus:ring-indigo-500',
                                'border-red-500 focus:border-red-500' => $errors->has('description'),
                                'border-gray-300 focus:border-indigo-500' => !$errors->has('description'),
                            ])
                        >{{ old('description', $course?->description) }}</textarea>

                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Kategoria --}}
                    <div>
                        <label for="course-category"
                                class="mb-2 block text-sm font-medium text-gray-700">
                            Kategoria
                        </label>

                        <x-ui.select
                            id="course-category"
                            name="category_id"
                            :options="$categories"
                            value-key="id"
                            label-key="name"
                            :selected="old('category_id', $course?->category_id)"
                            placeholder="Wybierz kategorię"
                            :invalid="$errors->has('category_id')"
                        />

                        @error('category_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Poziom trudności --}}
                    <div>
                        <label for="course-difficulty"
                                class="mb-2 block text-sm font-medium text-gray-700">
                            Poziom trudności
                        </label>

                        <x-ui.select
                            id="course-difficulty"
                            name="difficulty"
                            :options="\App\Models\Course::difficultyOptions()"
                            :selected="old('difficulty', $course?->difficulty)"
                            placeholder="Wybierz poziom"
                            :invalid="$errors->has('difficulty')"
                        />

                        @error('difficulty')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    @if (auth()->user()->isAdmin())
                        <div>
                            <label for="course-instructor" class="mb-2 block text-sm font-medium text-gray-700">
                                Prowadzący kurs
                            </label>

                            <x-ui.select
                                id="course-instructor"
                                name="instructor_id"
                                :options="$instructors"
                                value-key="id"
                                label-key="name"
                                :selected="old('instructor_id', $course?->instructor_id)"
                                placeholder="Wybierz prowadzącego"
                                :invalid="$errors->has('instructor_id')"
                            />

                            @error('instructor_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    @endif

                </div>

                <div class="mt-8 flex justify-end gap-3">
                    <x-ui.secondary-button
                        type="button"
                        x-on:click="$dispatch('close')"
                    >
                        Anuluj
                    </x-ui.secondary-button>

                    <x-ui.primary-button>
                        {{ $isEditing ? 'Zapisz zmiany' : 'Dodaj kurs' }}
                    </x-ui.primary-button>
                </div>
            </form>
        </div>
    </x-ui.modal>
</div>
