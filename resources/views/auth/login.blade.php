
<x-guest-layout>
    <div class="mb-6 text-center">
        <h1 class="text-xl font-semibold text-gray-800">Logowanie</h1>
        <p class="mt-1 text-sm text-gray-500">Zaloguj się, aby kontynuować naukę.</p>
    </div>

    <x-ui.auth-session-status class="mb-4" :status="session('status')" />

    @include('forms.auth.login-form')
</x-guest-layout>
