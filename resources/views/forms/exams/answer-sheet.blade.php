                                <form
                                    action="{{ route('exams.submit', [$course, $exam, $attempt]) }}"
                                    method="POST"
                                    id="exam-form"
                                    data-save-url="{{ route('exams.saveDraft', [$course, $exam, $attempt]) }}"
                                >
                                    @csrf

                                    <div class="space-y-8">
                                        @foreach ($exam->questions as $questionIndex => $question)
                                            <div class="rounded-xl border border-gray-200 p-5">

                                                <h3 class="mb-4 font-semibold text-gray-900">
                                                    <span class="mr-2 text-indigo-600">
                                                        {{ $questionIndex + 1 }}.
                                                    </span>
                                                    {{ $question->content }}
                                                </h3>

                                                <div class="space-y-3">
                                                    @foreach ($question->answers as $answer)
                                                        <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-gray-200 p-3 transition hover:border-indigo-300 hover:bg-indigo-50">

                                                            <input
                                                                type="radio"
                                                                name="answers[{{ $question->id }}]"
                                                                value="{{ $answer->id }}"
                                                                @checked(old('answers.'.$question->id, ($attempt->answers_draft ?? [])[$question->id] ?? null) == $answer->id)
                                                                class="mt-1 border-gray-300 text-indigo-600 focus:ring-indigo-500"
                                                            >

                                                            <span class="text-sm text-gray-700">
                                                                {{ $answer->content }}
                                                            </span>
                                                        </label>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    @if ($errors->any())
                                        <div class="mt-6 rounded-lg bg-red-50 p-4 text-sm text-red-700">
                                            @foreach ($errors->all() as $error)
                                                <p>{{ $error }}</p>
                                            @endforeach
                                        </div>
                                    @endif

                                    <div class="mt-8 border-t border-gray-200 pt-6">
                                        <x-ui.button
                                            type="submit"
                                            variant="success"
                                            size="lg"
                                            icon="heroicon-s-check-circle"
                                            class="w-full sm:w-auto"
                                        >
                                            Zakończ egzamin i sprawdź wynik
                                        </x-ui.button>
                                    </div>
                                </form>
