                                        <form
                                            action="{{ route('exams.start', [$course, $exam]) }}"
                                            method="POST"
                                        >
                                            @csrf

                                            <x-ui.button
                                                type="submit"
                                                variant="primary"
                                                size="lg"
                                                icon="heroicon-o-arrow-path"
                                            >
                                                Podejdź ponownie
                                            </x-ui.button>
                                        </form>
