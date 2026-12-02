<x-app-layout>
    <x-slot name="title">Profil Saya</x-slot>

    @php
        $passwordErrors = $errors->updatePassword;
    @endphp

    <div class="mb-7">
        <span class="sticker bg-[#F472B6]">Akun</span>
        <h1 class="page-title mt-4">Profil Saya</h1>
        <p class="page-subtitle">Kelola nama, email, dan password akun Anda.</p>
    </div>

    @if (session('status'))
        <div class="mb-5 rounded-md border-2 border-[#0A0A0A] bg-[#14B8A6] px-4 py-3 text-sm font-bold text-[#0A0A0A] shadow-brutal-sm" role="status">
            {{ session('status') === 'password-updated' ? 'Password berhasil diperbarui.' : 'Profil berhasil diperbarui.' }}
        </div>
    @endif

    @if ($passwordErrors->any())
        <div class="mb-5 rounded-md border-2 border-[#0A0A0A] bg-[#EF4444] px-4 py-3 text-sm font-bold text-white shadow-brutal-sm" role="alert">
            <p class="font-semibold">Password belum dapat diperbarui.</p>
            <ul class="mt-1 list-disc space-y-0.5 pl-5">
                @foreach ($passwordErrors->all() as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-2">
        <section class="card card-body">
            <span class="sticker bg-[#FACC15]">Informasi Akun</span>
            <h2 class="mt-4 font-display text-lg uppercase text-[#0A0A0A]">Informasi akun</h2>
            <form method="POST" action="{{ route('profile.update') }}" class="mt-5 space-y-4">
                @csrf @method('PATCH')
                <div><label class="form-label" for="name">Nama</label><input id="name" name="name" value="{{ old('name', $user->name) }}" class="form-input" required>@error('name') <p class="form-error">{{ $message }}</p> @enderror</div>
                <div><label class="form-label" for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" class="form-input" required>@error('email') <p class="form-error">{{ $message }}</p> @enderror</div>
                <button class="btn-primary">Simpan Profil</button>
            </form>
        </section>

        <section class="card card-body">
            <span class="sticker bg-[#FB923C]">Keamanan</span>
            <h2 class="mt-4 font-display text-lg uppercase text-[#0A0A0A]">Ubah password</h2>
            <form method="POST" action="{{ route('password.update') }}" class="mt-5 space-y-4">
                @csrf @method('PUT')
                <div><label class="form-label" for="current_password">Password saat ini</label><input id="current_password" type="password" name="current_password" class="form-input" required>@foreach ($passwordErrors->get('current_password') as $message)<p class="form-error">{{ $message }}</p>@endforeach</div>
                <div><label class="form-label" for="new_password">Password baru</label><input id="new_password" type="password" name="password" class="form-input" required>@foreach ($passwordErrors->get('password') as $message)<p class="form-error">{{ $message }}</p>@endforeach</div>
                <div><label class="form-label" for="password_confirmation">Konfirmasi password baru</label><input id="password_confirmation" type="password" name="password_confirmation" class="form-input" required>@foreach ($passwordErrors->get('password_confirmation') as $message)<p class="form-error">{{ $message }}</p>@endforeach</div>
                <button class="btn-primary">Ubah Password</button>
            </form>
        </section>
    </div>
</x-app-layout>
