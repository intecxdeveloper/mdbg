<!-- <section class="space-y-6">
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Padam Akaun') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('Setelah akaun anda dipadam, semua sumber dan data akan dipadam secara kekal. Sebelum memadam akaun, sila muat turun sebarang data atau maklumat yang ingin dikekalkan.') }}
        </p>
    </header>

    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >{{ __('Padam Akaun') }}</x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-lg font-medium text-gray-900">
                {{ __('Adakah anda pasti mahu memadam akaun anda?') }}
            </h2>

            <p class="mt-1 text-sm text-gray-600">
                {{ __('Setelah akaun anda dipadam, semua sumber dan data akan dipadam secara kekal. Sila masukkan kata laluan untuk mengesahkan pemadaman akaun secara kekal.') }}
            </p>

            <div class="mt-6">
                <x-input-label for="password" value="{{ __('Kata Laluan') }}" class="sr-only" />

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1 block w-3/4"
                    placeholder="{{ __('Kata Laluan') }}"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">
                    {{ __('Batal') }}
                </x-secondary-button>

                <x-danger-button class="ms-3">
                    {{ __('Padam Akaun') }}
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section> -->
