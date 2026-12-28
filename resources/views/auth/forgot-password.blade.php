
<x-guest-layout>
    <div class="mb-6 text-center">
        <h1 class="text-xl font-semibold text-gray-800">Nie pamiętasz hasła?</h1>
        <p class="mt-1 text-sm text-gray-500">Odzyskaj dostęp do swojego konta.</p>
    </div>

    <div class="mb-4 text-sm text-gray-600 leading-6">
        Nie ma problemu. Podaj adres e-mail użyty podczas rejestracji,
        a wyślemy Ci link umożliwiający ustawienie nowego hasła.
    </div>

    <x-ui.auth-session-status class="mb-4" :status="session('status')" />

    @include('forms.auth.forgot-password-form')
</x-guest-layout>
