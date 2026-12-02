<x-guest-layout>
    <div class="mb-6">
        <span class="sticker bg-[#F472B6] text-[#0A0A0A]">Konfirmasi</span>
        <h1 class="mt-4 font-display text-3xl uppercase leading-none tracking-tight text-[#0A0A0A]">Area Aman</h1>
        <p class="mt-3 text-sm font-medium leading-6 text-[#525252]">Ini adalah area aman aplikasi. Konfirmasi password Anda sebelum melanjutkan.</p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="form-input mt-1.5" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="form-error" />
        </div>

        <div class="flex items-center justify-end border-t-2 border-[#0A0A0A] pt-5">
            <x-primary-button class="btn-primary">
                {{ __('Confirm') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
