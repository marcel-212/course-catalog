<div class="relative overflow-hidden rounded-xl">

    <div class="flex flex-wrap gap-4 blur-sm select-none pointer-events-none"
            aria-hidden="true">

        @foreach (['Egzamin podstawowy', 'Egzamin końcowy', 'Test wiedzy'] as $index => $title)
            <div class="flex-1 min-w-[220px] border border-gray-200 rounded-xl p-5">
                <div class="flex items-center gap-3 mb-4">
                    <span class="flex items-center justify-center w-10 h-10 rounded-lg bg-indigo-50 text-indigo-600">
                        <x-heroicon-o-academic-cap class="w-6 h-6" />
                    </span>

                    <span class="font-semibold text-gray-900">
                        {{ $title }}
                    </span>
                </div>

                <div class="h-3 w-2/3 rounded bg-gray-200 mb-3"></div>
                <div class="h-3 w-1/2 rounded bg-gray-200"></div>

                <div class="mt-5 h-10 rounded-lg bg-gray-200"></div>
            </div>
        @endforeach

    </div>

    <div class="absolute inset-0 flex items-center justify-center bg-white/70 p-6">
        <div class="max-w-md text-center">

            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-indigo-100 text-indigo-600">
                <x-heroicon-o-lock-closed class="h-7 w-7" />
            </div>

            <h3 class="text-lg font-bold text-gray-900">
                Egzaminy są zablokowane
            </h3>

            <p class="mt-2 text-sm text-gray-600">
                Zapisz się na kurs, aby uzyskać dostęp do egzaminów i sprawdzić swoją wiedzę.
            </p>

        </div>
    </div>

</div>