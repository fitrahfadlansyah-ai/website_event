<x-guest-layout>
    <x-slot name="title">Masuk</x-slot>

    <div class="mb-7">
        <span class="sticker bg-[#FACC15] text-[#0A0A0A]">Portal Event</span>
        <h1 class="mt-4 font-display text-3xl uppercase leading-none tracking-tight text-[#0A0A0A]">Masuk ke Akun Anda</h1>
        <p class="mt-3 text-sm font-medium text-[#525252]">Gunakan akun admin atau petugas yang telah terdaftar.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" value="Email" />
            <div class="input-with-icon relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 z-10 grid w-11 place-items-center text-[#737373]">
                    <svg class="input-icon h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 6h16v12H4z"/><path d="m4 7 8 6 8-6"/></svg>
                </span>
                <x-text-input id="email" class="form-input mt-1.5 pl-11" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="admin@example.com" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="form-error" />
        </div>

        <div>
            <x-input-label for="password" value="Password" />
            <div class="input-with-icon relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 z-10 grid w-11 place-items-center text-[#737373]">
                    <svg class="input-icon h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="5" y="10" width="14" height="10" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
                </span>
                <x-text-input id="password" class="form-input mt-1.5 pl-11" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
            </div>
            <x-input-error :messages="$errors->get('password')" class="form-error" />
        </div>

        <div class="flex items-center justify-between gap-4">
            <label for="remember_me" class="inline-flex items-center gap-2 text-sm font-bold text-[#404040]">
                <input id="remember_me" type="checkbox" class="rounded-sm border-2 border-[#0A0A0A] bg-white text-[#0A0A0A] shadow-brutal-xs focus:ring-[#0A0A0A]" name="remember">
                Ingat saya
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm font-extrabold uppercase tracking-wide text-[#0A0A0A] underline decoration-[#0A0A0A] decoration-2 underline-offset-4" href="{{ route('password.request') }}">Lupa password?</a>
            @endif
        </div>

        <x-primary-button class="btn-primary w-full py-3">Masuk</x-primary-button>
    </form>
</x-guest-layout>
