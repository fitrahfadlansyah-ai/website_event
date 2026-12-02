<x-guest-layout>
    <div class="mb-6">
        <span class="sticker bg-[#FB923C] text-[#0A0A0A]">Reset Password</span>
        <h1 class="mt-4 font-display text-3xl uppercase leading-none tracking-tight text-[#0A0A0A]">Lupa Password?</h1>
        <p class="mt-3 text-sm font-medium leading-6 text-[#525252]">Tidak masalah. Masukkan email akun Anda dan kami akan mengirim tautan untuk memilih password baru.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="form-input mt-1.5" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="form-error" />
        </div>

        <div class="flex items-center justify-end border-t-2 border-[#0A0A0A] pt-5">
            <x-primary-button class="btn-primary">
                {{ __('Email Password Reset Link') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
