@php 
    $course = $course ?? null;
    $isEditing = $course !== null;

    $formAction = $isEditing ? route('courses.update', $course) : route('courses.store');
@endphp

<div>
    <x-primary-button 
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'create-course')"
    >
        <svg class="h-5 w-5" fill="none" stroke="currentColor"
            viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round"
                stroke-width="2" d="M12 5v14m-7-7h14"/>
        </svg>

        {{ $isEditing ? 'Edytuj kurs' : 'Dodaj kurs' }}
    </x-primary-button>
    
    <x-modal name="create-course" focusable :show="$errors->any()">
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

                        <select
                            id="course-category"
                            name="category_id"
                            @class([
                                'w-full rounded-xl shadow-sm focus:ring-indigo-500',
                                'border-red-500 focus:border-red-500' => $errors->has('category_id'),
                                'border-gray-300 focus:border-indigo-500' => !$errors->has('category_id'),
                            ])
                        >
                            <option value="">Wybierz kategorię</option>

                            @foreach($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    @selected(old('category_id', $course?->category_id == $category->id) == $category->id)
                                >
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>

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

                        <select
                            id="course-difficulty"
                            name="difficulty"
                            @class([
                                'w-full rounded-xl shadow-sm focus:ring-indigo-500',
                                'border-red-500 focus:border-red-500' => $errors->has('difficulty'),
                                'border-gray-300 focus:border-indigo-500' => !$errors->has('difficulty'),
                            ])
                        >
                            <option value="">Wybierz poziom</option>

                            @foreach(\App\Models\Course::difficultyOptions() as $value => $label)
                                <option
                                    value="{{ $value }}"
                                    @selected(old('difficulty', $course?->difficulty) === $value)
                                >
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>

                        @error('difficulty')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <div class="mt-8 flex justify-end gap-3">
                    <x-secondary-button
                        type="button"
                        x-on:click="$dispatch('close')"
                    >
                        Anuluj
                    </x-secondary-button>

                    <x-primary-button>
                        {{ $isEditing ? 'Zapisz zmiany' : 'Dodaj kurs' }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </x-modal>
</div>