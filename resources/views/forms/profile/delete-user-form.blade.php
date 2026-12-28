
<section class="space-y-6">
    <header>
        <h2 class="text-lg font-semibold text-gray-900">
            Usuń konto
        </h2>

        <p class="mt-1 text-sm text-gray-600 leading-6">
            Usunięcie konta jest nieodwracalne. Wszystkie dane i zasoby
            powiązane z kontem zostaną trwale usunięte. Przed usunięciem
            konta pobierz wszystkie informacje, które chcesz zachować.
        </p>
    </header>

    <x-ui.danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >
        Usuń konto
    </x-ui.danger-button>

    <x-ui.modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-lg font-semibold text-gray-900">
                Czy na pewno chcesz usunąć konto?
            </h2>

            <p class="mt-2 text-sm text-gray-600 leading-6">
                Tej operacji nie można cofnąć. Wszystkie dane powiązane
                z Twoim kontem zostaną trwale usunięte. Wpisz hasło,
                aby potwierdzić usunięcie konta.
            </p>

            <div class="mt-6">
                <x-ui.input-label for="password" value="Hasło" class="sr-only" />

                <x-ui.text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1 block w-full"
                    placeholder="Wpisz swoje hasło"
                />

                <x-ui.input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <x-ui.secondary-button x-on:click="$dispatch('close')">
                    Anuluj
                </x-ui.secondary-button>

                <x-ui.danger-button>
                    Usuń konto
                </x-ui.danger-button>
            </div>
        </form>
    </x-ui.modal>
</section>
