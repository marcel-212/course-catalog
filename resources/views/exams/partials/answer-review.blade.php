                                {{-- Przegląd odpowiedzi --}}
                                <div class="mt-8">
                                    <h3 class="mb-5 text-xl font-bold text-gray-900">
                                        Przegląd odpowiedzi
                                    </h3>

                                    <div class="space-y-6">
                                        @foreach ($attempt->answers as $answerIndex => $attemptAnswer)
                                            <div class="rounded-xl border border-gray-200 p-5">

                                                <h4 class="mb-4 font-semibold text-gray-900">
                                                    {{ $answerIndex + 1 }}.
                                                    {{ $attemptAnswer->question_content }}
                                                </h4>

                                                <div class="space-y-2">
                                                    @foreach ($attemptAnswer->answers_snapshot ?? [] as $snapshotAnswer)
                                                        @php
                                                            $wasSelected = $attemptAnswer->exam_answer_id !== null
                                                                ? (int) $attemptAnswer->exam_answer_id === (int) ($snapshotAnswer['id'] ?? 0)
                                                                : $attemptAnswer->answer_content === $snapshotAnswer['content'];

                                                            $isCorrectAnswer = (bool) $snapshotAnswer['is_correct'];
                                                        @endphp

                                                        <div class="flex items-start gap-3 rounded-lg border p-3
                                                            {{ $isCorrectAnswer
                                                                ? 'border-green-300 bg-green-50'
                                                                : ($wasSelected ? 'border-red-300 bg-red-50' : 'border-gray-200') }}"
                                                        >
                                                            <div class="mt-0.5 shrink-0">
                                                                @if ($isCorrectAnswer)
                                                                    <x-heroicon-s-check-circle class="h-5 w-5 text-green-600" />
                                                                @elseif ($wasSelected)
                                                                    <x-heroicon-s-x-circle class="h-5 w-5 text-red-600" />
                                                                @else
                                                                    <span class="block h-5 w-5 rounded-full border border-gray-300"></span>
                                                                @endif
                                                            </div>

                                                            <div class="min-w-0">
                                                                <p class="text-sm
                                                                    {{ $isCorrectAnswer ? 'font-medium text-green-800' : ($wasSelected ? 'font-medium text-red-800' : 'text-gray-700') }}">
                                                                    {{ $snapshotAnswer['content'] }}
                                                                </p>

                                                                @if ($wasSelected)
                                                                    <span class="mt-1 block text-xs text-gray-500">
                                                                        Twoja odpowiedź
                                                                    </span>
                                                                @endif

                                                                @if ($isCorrectAnswer)
                                                                    <span class="mt-1 block text-xs font-medium text-green-700">
                                                                        Poprawna odpowiedź
                                                                    </span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>

                                                @if (!$attemptAnswer->is_correct)
                                                    <p class="mt-3 text-sm font-medium text-red-600">
                                                        Odpowiedź niepoprawna
                                                    </p>
                                                @else
                                                    <p class="mt-3 text-sm font-medium text-green-600">
                                                        Odpowiedź poprawna
                                                    </p>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

