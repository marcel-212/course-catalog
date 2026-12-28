                                    <form
                                        action="{{ route('exams.start', [$course, $exam]) }}"
                                        method="POST"
                                        class="mt-6"
                                    >
                                        @csrf

                                        <x-ui.button
                                            type="submit"
                                            variant="primary"
                                            size="lg"
                                            icon="heroicon-o-play"
                                        >
                                            Rozpocznij egzamin
                                        </x-ui.button>
                                    </form>
