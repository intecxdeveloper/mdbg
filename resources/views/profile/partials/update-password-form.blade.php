<section class="profile-form-section">
    <form method="post" action="{{ route('password.update') }}" class="profile-form">
        @csrf
        @method('put')

        <div class="profile-field">
            <x-input-label for="update_password_current_password" :value="__('Kata Laluan Semasa')" />
            <x-text-input id="update_password_current_password" name="current_password" type="password" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div class="profile-field">
            <x-input-label for="update_password_password" :value="__('Kata Laluan Baru')" />
            <x-text-input id="update_password_password" name="password" type="password" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div class="profile-field">
            <x-input-label for="update_password_password_confirmation" :value="__('Sahkan Kata Laluan')" />
            <div class="relative">
                <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="pr-12" autocomplete="new-password" />
                <div id="password-icon" class="absolute right-4 top-1/2 -translate-y-1/2 hidden"></div>
            </div>
            <div id="password-message" class="mt-2 text-sm hidden"></div>
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="profile-form-actions">
            <x-primary-button>
                <i data-lucide="save"></i>
                <span>{{ __('Simpan') }}</span>
            </x-primary-button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="profile-save-message"
                >{{ __('Kata laluan berjaya dikemaskini.') }}</p>
            @endif
        </div>
    </form>
</section>
