<x-guest-layout>
    <div class="mb-6">
        <span class="sticker bg-[#14B8A6] text-[#0A0A0A]">Reset Password</span>
        <h1 class="mt-4 font-display text-3xl uppercase leading-none tracking-tight text-[#0A0A0A]">Password Baru</h1>
        <p class="mt-3 text-sm font-medium leading-6 text-[#525252]">Pastikan password baru Anda berbeda dari password sebelumnya.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="form-input mt-1.5" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="form-error" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="form-input mt-1.5" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="form-error" />
        </div>

        <div>
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" class="form-input mt-1.5" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="form-error" />
        </div>

        <div class="flex items-center justify-end border-t-2 border-[#0A0A0A] pt-5">
            <x-primary-button class="btn-primary">
                {{ __('Reset Password') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
