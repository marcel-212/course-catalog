
<x-guest-layout>
    <div class="mb-6 text-center">
        <h1 class="text-xl font-semibold text-gray-800">Potwierdź adres e-mail</h1>
    </div>

    <div class="mb-4 text-sm text-gray-600 leading-6">
        Dziękujemy za rejestrację! Zanim rozpoczniesz korzystanie z platformy,
        potwierdź swój adres e-mail, klikając link wysłany na podany adres.

        Jeśli wiadomość do Ciebie nie dotarła, możesz wysłać ją ponownie.
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 rounded-md bg-green-50 border border-green-200 p-3 text-sm text-green-700">
            Nowy link potwierdzający został wysłany na Twój adres e-mail.
        </div>
    @endif

    <div class="mt-6 flex flex-col gap-4">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <x-primary-button class="w-full justify-center">
                Wyślij ponownie link potwierdzający
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="text-center">
            @csrf

            <button
                type="submit"
                class="text-sm text-gray-500 hover:text-gray-800 transition-colors"
            >
                Wyloguj się
            </button>
        </form>
    </div>
</x-guest-layout>
