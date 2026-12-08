
<div class="relative overflow-hidden rounded-xl">

    <div class="space-y-4 blur-sm select-none pointer-events-none" aria-hidden="true">

        @foreach (['Wprowadzenie do kursu', 'Podstawowe zagadnienia', 'Praktyczne zastosowanie', 'Podsumowanie materiału'] as $index => $title)
            <div class="py-5 flex items-center gap-4 border-b border-gray-100">
                <span class="flex items-center justify-center w-9 h-9 rounded-lg bg-indigo-50 text-indigo-700 font-semibold">
                    {{ $index + 1 }}
                </span>

                <div class="flex-1">
                    <h3 class="font-semibold text-gray-900">
                        {{ $title }}
                    </h3>

                    <p class="mt-2 text-sm text-gray-500">
                        Materiał lekcji dostępny po zapisaniu na kurs.
                    </p>
                </div>

                <div class="h-10 w-32 rounded-lg bg-gray-200"></div>
            </div>
        @endforeach

    </div>

    <div class="absolute inset-0 flex items-center justify-center bg-white/70 p-6">
        <div class="max-w-md text-center">
            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-indigo-100 text-indigo-600">
                <x-heroicon-o-lock-closed class="h-7 w-7" />
            </div>

            <h3 class="text-lg font-bold text-gray-900">
                Lekcje są zablokowane
            </h3>

            <p class="mt-2 text-sm text-gray-600">
                Zapisz się na kurs, aby odblokować wszystkie lekcje i rozpocząć naukę.
            </p>
        </div>
    </div>

</div>
