
                                <div class="rounded-xl border p-6 text-center
                                    {{ $attempt->passed
                                        ? 'border-green-200 bg-green-50'
                                        : 'border-red-200 bg-red-50' }}"
                                >
                                    @if ($attempt->passed)
                                        <x-heroicon-s-check-circle class="mx-auto h-14 w-14 text-green-600" />

                                        <h3 class="mt-3 text-2xl font-bold text-green-800">
                                            Egzamin zaliczony!
                                        </h3>
                                    @else
                                        <x-heroicon-s-x-circle class="mx-auto h-14 w-14 text-red-600" />

                                        <h3 class="mt-3 text-2xl font-bold text-red-800">
                                            Egzamin niezaliczony
                                        </h3>
                                    @endif

                                    <p class="mt-2 text-sm text-gray-600">
                                        Twój wynik:
                                    </p>

                                    <p class="mt-1 text-4xl font-bold
                                        {{ $attempt->passed ? 'text-green-700' : 'text-red-700' }}">
                                        {{ number_format((float) $attempt->percentage, 2) }}%
                                    </p>

                                    <div class="mt-5 flex flex-wrap justify-center gap-6 text-sm text-gray-600">
                                        <span>
                                            Poprawne odpowiedzi:
                                            <strong>{{ $attempt->correct_answers }}</strong>
                                        </span>

                                        <span>
                                            Wszystkie pytania:
                                            <strong>{{ $attempt->total_questions }}</strong>
                                        </span>

                                        <span>
                                            Wymagany wynik:
                                            <strong>{{ $exam->passing_percentage }}%</strong>
                                        </span>
                                    </div>
                                </div>

                                @if (!$attempt->passed)
                                    <div class="mt-6 text-center">
                                        @include('forms.exams.retry-exam')
                                    </div>
                                @endif

