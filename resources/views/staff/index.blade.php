<x-app-layout>
    <x-slot name="title">Akun Petugas</x-slot>

    <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <span class="sticker bg-[#14B8A6]">Crew</span>
            <h1 class="page-title mt-4">Akun Petugas</h1>
            <p class="page-subtitle">Kelola akses petugas untuk scan dan operasional event.</p>
        </div>
        <button type="button" onclick="document.getElementById('create-staff').classList.remove('hidden')" class="btn-primary">+ Tambah Petugas</button>
    </div>

    <section id="create-staff" class="card card-body mt-7 hidden">
        <h2 class="font-display text-lg uppercase text-[#0A0A0A]">Tambah petugas baru</h2>
        <form method="POST" action="{{ route('staff.store') }}" class="mt-4 grid gap-4 md:grid-cols-2">
            @csrf
            <div><label class="form-label" for="name">Nama</label><input id="name" name="name" value="{{ old('name') }}" class="form-input" required>@error('name') <p class="form-error">{{ $message }}</p> @enderror</div>
            <div><label class="form-label" for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" class="form-input" required>@error('email') <p class="form-error">{{ $message }}</p> @enderror</div>
            <div><label class="form-label" for="password">Password</label><input id="password" type="password" name="password" class="form-input" required>@error('password') <p class="form-error">{{ $message }}</p> @enderror</div>
            <div><label class="form-label" for="password_confirmation">Konfirmasi Password</label><input id="password_confirmation" type="password" name="password_confirmation" class="form-input" required></div>
            <div class="flex gap-3 md:col-span-2"><button class="btn-primary">Buat Akun</button><button type="button" onclick="document.getElementById('create-staff').classList.add('hidden')" class="btn-secondary">Batal</button></div>
        </form>
    </section>

    <div class="table-wrap mt-6">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead><tr><th>Nama</th><th>Email</th><th>Status</th><th>Dibuat</th><th class="text-right">Aksi</th></tr></thead>
                <tbody>
                    @forelse ($staff as $member)
                        <tr>
                            <td><p class="font-extrabold text-slate-900">{{ $member->name }}</p><p class="text-xs font-medium text-slate-500">ID {{ $member->id }}</p></td>
                            <td class="font-medium">{{ $member->email }}</td>
                            <td><span @class(['badge-emerald' => $member->is_active, 'badge-rose' => ! $member->is_active])>{{ $member->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                            <td class="font-medium">{{ $member->created_at->format('d M Y') }}</td>
                            <td class="text-right">
                                <div class="flex items-center justify-end gap-3">
                                    <button type="button" onclick="document.getElementById('edit-{{ $member->id }}').classList.toggle('hidden')" class="text-xs font-extrabold uppercase tracking-wide text-[#0A0A0A] underline decoration-[#0A0A0A] decoration-2 underline-offset-4">Edit</button>
                                    @if ($member->is_active)
                                        <form method="POST" action="{{ route('staff.destroy', $member) }}" onsubmit="return confirm('Nonaktifkan akun petugas ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-xs font-extrabold uppercase tracking-wide text-rose-600">Nonaktifkan</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        <tr id="edit-{{ $member->id }}" class="hidden bg-[#EEF0FF]">
                            <td colspan="5">
                                <form method="POST" action="{{ route('staff.update', $member) }}" class="grid gap-3 p-4 md:grid-cols-4">
                                    @csrf @method('PUT')
                                    <div><label class="form-label">Nama</label><input name="name" value="{{ $member->name }}" class="form-input" required></div>
                                    <div><label class="form-label">Email</label><input type="email" name="email" value="{{ $member->email }}" class="form-input" required></div>
                                    <div><label class="form-label">Password Baru</label><input type="password" name="password" class="form-input" placeholder="Kosongkan jika tetap"></div>
                                    <div><label class="form-label">Konfirmasi</label><input type="password" name="password_confirmation" class="form-input"></div>
                                    <div class="flex items-center gap-3 md:col-span-4">
                                        <input type="hidden" name="is_active" value="0">
                                        <label class="flex items-center gap-2 text-sm font-bold text-slate-700"><input type="checkbox" name="is_active" value="1" class="rounded-sm border-2 border-[#0A0A0A] text-[#0A0A0A] focus:ring-[#0A0A0A]" @checked($member->is_active)> Akun aktif</label>
                                        <button class="btn-primary">Simpan</button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-14 text-center font-medium text-slate-500">Belum ada akun petugas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">{{ $staff->links() }}</div>
</x-app-layout>
