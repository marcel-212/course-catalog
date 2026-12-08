
@php
    $lesson = $lesson ?? null;
    $isEditing = $lesson !== null;

    $formAction = $isEditing
        ? route('lessons.update', [$course, $lesson])
        : route('lessons.store', $course);

    $modalName = $isEditing ? 'edit-lesson-' . $lesson->id : 'create-lesson';

    $errorBag = $isEditing ? 'editLesson' . $lesson->id : 'lesson';

    $isRequiredForCertificate = $isEditing
        ? $course->requiredLessons->contains('id', $lesson->id)
        : false;
@endphp

<div>
    <button
        type="button"
        x-data
        x-on:click.prevent="$dispatch('open-modal', '{{ $modalName }}')"
        class="w-full rounded-lg border-2 border-indigo-600 bg-white
            px-2.5 py-1.5 text-xs font-semibold text-indigo-700
            hover:bg-indigo-50 active:bg-indigo-200
            transition-colors duration-200"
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

            <form action="{{ $formAction }}" method="POST" novalidate>
                @csrf

                @if($isEditing)
                    @method('PUT')
                @endif

                <div class="space-y-5">

                    {{-- Tytuł --}}
                    <div>
                        <label for="lesson-title-{{ $lesson?->id ?? 'new' }}"
                            class="mb-2 block text-sm font-medium text-gray-700">
                            Tytuł lekcji
                        </label>

                        <input
                            type="text"
                            id="lesson-title-{{ $lesson?->id ?? 'new' }}"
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
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Treść lekcji
                        </label>

                        <x-lessons.editor
                            name="content"
                            :value="old('content', $lesson?->content ?? '')"
                        />

                        @error('content', $errorBag)
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Czas trwania --}}
                    <div>
                        <label for="lesson-estimated-time-{{ $lesson?->id ?? 'new' }}"
                            class="mb-2 block text-sm font-medium text-gray-700">
                            Przewidywany czas (minuty)
                        </label>

                        <input
                            type="number"
                            id="lesson-estimated-time-{{ $lesson?->id ?? 'new' }}"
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
                        <label for="lesson-position-{{ $lesson?->id ?? 'new' }}"
                            class="mb-2 block text-sm font-medium text-gray-700">
                            Pozycja lekcji
                        </label>

                        <input
                            type="number"
                            id="lesson-position-{{ $lesson?->id ?? 'new' }}"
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

                    {{-- Wymaganie do ukończenia kursu --}}
                    <div>
                        <label class="flex items-start gap-3">
                            <input
                                type="checkbox"
                                name="required_for_certificate"
                                value="1"
                                @checked(old('required_for_certificate', $isRequiredForCertificate))
                                class="mt-1 rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                            >

                            <span>
                                <span class="block text-sm font-medium text-gray-700">
                                    Wymagana do ukończenia kursu
                                </span>
                                <span class="block text-sm text-gray-500">
                                    Uczestnik musi ukończyć tę lekcję, aby spełnić wymagania kursu i otrzymać certyfikat.
                                </span>
                            </span>
                        </label>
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
                        {{ $isEditing ? 'Zapisz zmiany' : 'Dodaj lekcję' }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </x-modal>
</div>
