@php
    $lesson = $lesson ?? null;
    $isEditing = $lesson !== null;

    $formAction = $isEditing
        ? route('lessons.update', [$course, $lesson])
        : route('lessons.store', $course);

    $modalName = $isEditing ? 'edit-lesson-' . $lesson->id : 'create-lesson';

    $errorBag = $isEditing ? 'edit-lesson'.$lesson->id : 'lesson';
@endphp
<div>
    {{-- Przycisk otwierający modal --}}
    <button
        x-data=""z
        x-on:click.prevent="$dispatch('open-modal', '{{ $modalName }}')"
        class="w-full rounded-lg bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700"
    >
        {{ $isEditing ? 'Edytuj lekcję' : 'Dodaj lekcję' }}

    </button>

    <x-modal :name="$modalName" focusable :show="$errors->getBag($errorBag)->any()">
        <div class="p-6">
            <div class="mb-6 flex items-center justify-between">
                <h2 class="text-2xl font-bold text-gray-900">
                    {{ $isEditing ? 'Edytuj lekcję' : 'Dodaj nową lekcję' }}
                </h2>
            </div>

            <form
                action="{{ $formAction }}"
                method="POST"
                novalidate
            >
                @csrf

                @if($isEditing)
                    @method('PUT')
                @endif

                <div class="space-y-5">

                    {{-- Tytuł --}}
                    <div>
                        <label for="lesson-title"
                            class="mb-2 block text-sm font-medium text-gray-700">
                            Tytuł lekcji
                        </label>

                        <input
                            type="text"
                            id="lesson-title"
                            name="title"
                            value="{{ old('title', $lesson?->title) }}"
                            maxlength="150"
                            placeholder="Np. Wprowadzenie do języka C#"
                            @class([
                                'w-full rounded-xl shadow-sm focus:ring-indigo-500',
                                'border-red-500 focus:border-red-500' => $errors->getBag($errorBag)->has('title'),
                                'border-gray-300 focus:border-indigo-500' => !$errors->getBag($errorBag)->has('title'),
                            ])
                        >

                        @error('title', $errorBag)
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Treść --}}
                    <div>
                        <label for="lesson-content"
                            class="mb-2 block text-sm font-medium text-gray-700">
                            Treść lekcji
                        </label>

                        <textarea
                            id="lesson-content"
                            name="content"
                            rows="6"
                            placeholder="Wprowadź treść lekcji..."
                            @class([
                                'w-full rounded-xl shadow-sm focus:ring-indigo-500',
                                'border-red-500 focus:border-red-500' => $errors->getBag($errorBag)->has('content'),
                                'border-gray-300 focus:border-indigo-500' => !$errors->getBag($errorBag)->has('content'),
                            ])
                        >{{ old('content', $lesson?->content) }}</textarea>

                        @error('content', $errorBag)
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Czas trwania --}}
                    <div>
                        <label for="lesson-estimated-time"
                            class="mb-2 block text-sm font-medium text-gray-700">
                            Przewidywany czas (minuty)
                        </label>

                        <input
                            type="number"
                            id="lesson-estimated-time"
                            name="estimated_time"
                            min="0"
                            value="{{ old('estimated_time', $lesson?->estimated_time ?? 0) }}"
                            @class([
                                'w-full rounded-xl shadow-sm focus:ring-indigo-500',
                                'border-red-500 focus:border-red-500' => $errors->getBag($errorBag)->has('estimated_time'),
                                'border-gray-300 focus:border-indigo-500' => !$errors->getBag($errorBag)->has('estimated_time'),
                            ])
                        >

                        @error('estimated_time', $errorBag)
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Pozycja --}}
                    <div>
                        <label for="lesson-position"
                            class="mb-2 block text-sm font-medium text-gray-700">
                            Pozycja lekcji
                        </label>

                        <input
                            type="number"
                            id="lesson-position"
                            name="position"
                            min="1"
                            value="{{ old('position', $lesson?->position ?? $course->lessons->count() + 1) }}"
                            @class([
                                'w-full rounded-xl shadow-sm focus:ring-indigo-500',
                                'border-red-500 focus:border-red-500' => $errors->getBag($errorBag)->has('position'),
                                'border-gray-300 focus:border-indigo-500' => !$errors->getBag($errorBag)->has('position'),
                            ])
                        >

                        @error('position', $errorBag)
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
                        Dodaj lekcję
                    </x-primary-button>
                </div>
            </form>
        </div>
    </x-modal>
</div>
