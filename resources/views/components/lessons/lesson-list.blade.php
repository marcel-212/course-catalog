
<section class="mt-6 w-full bg-white rounded-xl shadow-sm border border-gray-200 p-6">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-bold text-gray-900">
            Lekcje kursu
        </h2>

        <span class="text-sm text-gray-500">
            {{ $lessons->count() }} {{ $lessons->count() === 1 ? 'lekcja' : 'lekcji' }}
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
            @foreach ($lessons as $lesson)
                <div class="py-5 flex flex-col lg:flex-row lg:items-start gap-4">

                    {{-- Pozycja --}}
                    <div class="flex-shrink-0">
                        <span class="flex items-center justify-center w-9 h-9 rounded-lg bg-indigo-50 text-indigo-700 font-semibold">
                            {{ $lesson->position }}
                        </span>
                    </div>

                    {{-- Informacje o lekcji --}}
                    <div class="flex-1 min-w-0">
                        <h3 class="font-semibold text-gray-900">
                            {{ $lesson->title }}
                        </h3>

                        <p class="mt-2 text-sm text-gray-600 line-clamp-3">
                            {{ \Illuminate\Support\Str::limit(strip_tags($lesson->content), 200) }}
                        </p>

                        <p class="mt-2 text-xs text-gray-500">
                            Przewidywany czas: {{ $lesson->estimated_time }} min
                        </p>
                    </div>

                    {{-- Akcje --}}
                    @if(auth()->user()->isAdmin())
                    <div class="flex flex-row gap-2 lg:flex-col lg:w-32 flex-shrink-0">
                        <x-lessons.create-lesson
                            :course="$course"
                            :lesson="$lesson"
                        />
                        @if($lesson->trashed())
                            <x-lessons.restore-lesson
                                :course="$course"
                                :lesson="$lesson"
                            />
                        @else
                            <x-lessons.delete-lesson
                                :course="$course"
                                :lesson="$lesson"
                            />
                        @endif
                        <x-lessons.force-delete-lesson
                            :course="$course"
                            :lesson="$lesson"
                        />
                    </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</section>
