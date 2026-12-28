
                                <div class="mb-6 rounded-lg border border-indigo-200 bg-indigo-50 p-4">
                                    <div class="flex items-center gap-2 text-indigo-800">
                                        <x-heroicon-o-pencil-square class="h-5 w-5" />
                                        <span class="font-semibold">
                                            Egzamin w trakcie
                                            @php
                                                $deadline = $attempt->started_at
                                                    ->copy()
                                                    ->addMinutes($attempt->duration_minutes);

                                                $remainingSeconds = max(0, $deadline->timestamp - now()->timestamp);
                                            @endphp
                                            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4">
                                                <div class="flex items-center justify-between">
                                                    <span class="font-semibold text-red-800">
                                                        Pozostały czas
                                                    </span>

                                                    <span
                                                        id="exam-timer"
                                                        data-seconds="{{ $remainingSeconds }}"
                                                        class="text-2xl font-bold tabular-nums text-red-700"
                                                    >
                                                        --:--
                                                    </span>
                                                </div>
                                            </div>
                                        </span>
                                    </div>

                                    <p class="mt-1 text-sm text-indigo-700">
                                        Zaznacz odpowiedzi na pytania, a następnie zakończ egzamin.
                                    </p>
                                </div>

                                @include('forms.exams.answer-sheet')

                            {{-- Egzamin zakończony: wynik --}}
