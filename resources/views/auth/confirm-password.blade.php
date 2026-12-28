
<x-guest-layout>
    <div class="mb-6 text-center">
        <h1 class="text-xl font-semibold text-gray-800">Potwierdź hasło</h1>
        <p class="mt-1 text-sm text-gray-500">Wymagane jest dodatkowe potwierdzenie tożsamości.</p>
    </div>

    <div class="mb-4 text-sm text-gray-600 leading-6">
        To jest bezpieczna część platformy. Aby kontynuować,
        wpisz ponownie swoje hasło.
    </div>

    @include('forms.auth.confirm-password-form')
</x-guest-layout>
