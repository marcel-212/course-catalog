            {{-- Lewy panel: lista egzaminów --}}
            <aside class="lg:col-span-4">
                <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

                    <div class="border-b border-gray-200 p-5">
                        <h2 class="font-bold text-gray-900">
                            Egzaminy
                        </h2>

                        <p class="mt-1 text-sm text-gray-500">
                            {{ $totalExams }} egzaminów w kursie
                        </p>
                    </div>

                    <div class="divide-y divide-gray-100">
                        @foreach ($course->exams as $index => $item)
                            @php
                                $status = $examNavigationStatuses[$item->id];
                                $itemPassed = $status['isPassed'];
                                $itemAttempt = $status['hasAttempt'];
                                $itemAvailable = $status['isAvailable'];
                                $isCurrent = $item->id === $exam->id;
                            @endphp

                            <a
                                href="{{ route('exams.show', [$course, $item]) }}"
                                class="flex items-start gap-3 border-l-4 p-4 transition
                                {{ $isCurrent
                                    ? 'border-indigo-600 bg-indigo-50'
                                    : 'border-transparent hover:bg-gray-50' }}"
                            >
                                <div class="mt-0.5 shrink-0">
                                    @if ($itemPassed)
                                        <x-heroicon-s-check-circle class="h-6 w-6 text-green-600" />
                                    @elseif ($itemAttempt)
                                        <x-heroicon-o-pencil-square class="h-6 w-6 text-indigo-600" />
                                    @elseif ($itemAvailable)
                                        <x-heroicon-o-play-circle class="h-6 w-6 text-gray-400" />
                                    @else
                                        <x-heroicon-o-lock-closed class="h-6 w-6 text-gray-400" />
                                    @endif
                                </div>

                                <div class="min-w-0 flex-1">
                                    <p class="mb-1 text-xs text-gray-400">
                                        Egzamin {{ $index + 1 }}
                                    </p>

                                    <p class="text-sm font-medium
                                        {{ $isCurrent ? 'text-indigo-700' : 'text-gray-800' }}">
                                        {{ $item->title }}
                                    </p>

                                    @if ($itemPassed)
                                        <span class="mt-1 inline-block text-xs text-green-600">
                                            Zaliczone
                                        </span>
                                    @elseif ($itemAttempt)
                                        <span class="mt-1 inline-block text-xs text-indigo-600">
                                            Rozpoczęty
                                        </span>
                                    @elseif ($itemAvailable)
                                        <span class="mt-1 inline-block text-xs text-gray-500">
                                            Dostępny
                                        </span>
                                    @else
                                        <span class="mt-1 inline-block text-xs text-gray-500">
                                            Zablokowany
                                        </span>
                                    @endif
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </aside>

