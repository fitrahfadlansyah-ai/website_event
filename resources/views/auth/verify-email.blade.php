<x-guest-layout>
    <div class="mb-6">
        <span class="sticker bg-[#6366F1] text-white">Verifikasi</span>
        <h1 class="mt-4 font-display text-3xl uppercase leading-none tracking-tight text-[#0A0A0A]">Verifikasi Email</h1>
        <p class="mt-3 text-sm font-medium leading-6 text-[#525252]">Terima kasih sudah mendaftar! Klik tautan yang kami kirim melalui email untuk memverifikasi alamat Anda. Belum menerima email? Kirim ulang tautan verifikasi.</p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 rounded-md border-2 border-[#0A0A0A] bg-[#14B8A6] px-4 py-3 text-sm font-bold text-[#0A0A0A] shadow-brutal-sm">
            {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
    @endif

    <div class="mt-6 flex flex-col gap-3 border-t-2 border-[#0A0A0A] pt-5 sm:flex-row sm:items-center sm:justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button class="btn-primary">
                {{ __('Resend Verification Email') }}
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-sm font-extrabold uppercase tracking-wide text-[#0A0A0A] underline decoration-[#0A0A0A] decoration-2 underline-offset-4">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
