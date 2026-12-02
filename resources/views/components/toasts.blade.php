
@if (session('success') || session('error') || session('warning') || $errors->any())
    <div
        x-data="{ show: true }"
        x-init="setTimeout(() => show = false, 5000)"
        x-show="show"
        x-transition
        class="fixed top-5 right-5 z-[100] w-full max-w-sm px-4"
    >
        @if (session('success'))
            <div class="rounded-lg bg-green-100 border border-green-300 text-green-800 p-4 shadow-lg">
                <div class="flex items-center justify-between gap-3">
                    <span>{{ session('success') }}</span>
                    <button @click="show = false" type="button" class="font-bold">×</button>
                </div>
            </div>

        @elseif (session('error'))
            <div class="rounded-lg bg-red-100 border border-red-300 text-red-800 p-4 shadow-lg">
                <div class="flex items-center justify-between gap-3">
                    <span>{{ session('error') }}</span>
                    <button @click="show = false" type="button" class="font-bold">×</button>
                </div>
            </div>

        @elseif (session('warning'))
            <div class="rounded-lg bg-amber-100 border border-amber-300 text-amber-800 p-4 shadow-lg">
                <div class="flex items-center justify-between gap-3">
                    <span>{{ session('warning') }}</span>
                    <button @click="show = false" type="button" class="font-bold">×</button>
                </div>
            </div>

        @elseif ($errors->any())
            <div class="rounded-lg bg-red-100 border border-red-300 text-red-800 p-4 shadow-lg">
                <div class="flex items-center justify-between gap-3">
                    <span>Formularz zawiera błędy. Sprawdź zaznaczone pola.</span>
                    <button @click="show = false" type="button" class="font-bold">×</button>
                </div>
            </div>
        @endif
    </div>
@endif
