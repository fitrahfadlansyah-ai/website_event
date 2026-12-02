@php
    $editing = isset($attendee);
@endphp

<div class="mx-auto max-w-3xl">
    <form method="POST" action="{{ $editing ? route('attendees.update', [$event, $attendee]) : route('attendees.store', $event) }}" class="card card-body space-y-5 animate-enter">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="form-label" for="name">Nama Lengkap</label>
                <input id="name" name="name" value="{{ old('name', $attendee->name ?? '') }}" class="form-input" required maxlength="255" autocomplete="name">
                @error('name') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label" for="gamer_tag">Gamer Tag <span class="font-medium normal-case tracking-normal text-slate-400">(opsional)</span></label>
                <input id="gamer_tag" name="gamer_tag" value="{{ old('gamer_tag', $attendee->gamer_tag ?? '') }}" class="form-input" maxlength="100">
                @error('gamer_tag') <p class="form-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="form-label" for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $attendee->email ?? '') }}" class="form-input" required maxlength="190" autocomplete="email">
                @error('email') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label" for="phone">Nomor Telepon <span class="font-medium normal-case tracking-normal text-slate-400">(opsional)</span></label>
                <input id="phone" name="phone" value="{{ old('phone', $attendee->phone ?? '') }}" class="form-input" maxlength="50" autocomplete="tel">
                @error('phone') <p class="form-error">{{ $message }}</p> @enderror
            </div>
        </div>

        @unless ($editing)
            <label class="flex items-start gap-3 rounded-md border-2 border-[#0A0A0A] bg-[#EEF0FF] p-4 shadow-brutal-xs">
                <input type="checkbox" name="send_email" value="1" class="mt-0.5 rounded-sm border-2 border-[#0A0A0A] text-[#0A0A0A] focus:ring-[#0A0A0A]" @checked(old('send_email'))>
                <span>
                    <span class="block text-sm font-extrabold text-slate-800">Kirim email tiket sekarang</span>
                    <span class="mt-0.5 block text-xs font-medium text-slate-500">Email akan masuk antrean dan dikirim oleh worker.</span>
                </span>
            </label>
        @endunless

        <div class="flex flex-col-reverse gap-3 border-t-2 border-[#0A0A0A] pt-5 sm:flex-row sm:justify-end">
            <a href="{{ route('attendees.index', $event) }}" class="btn-secondary">Batal</a>
            <button class="btn-primary">{{ $editing ? 'Simpan Perubahan' : 'Tambah Tamu & Tiket' }}</button>
        </div>
    </form>
</div>
