@php
    $editing = isset($event);
@endphp

<div class="grid gap-6 lg:grid-cols-3">
    <div class="card card-body space-y-5 lg:col-span-2">
        <div>
            <label class="form-label" for="name">Nama Event</label>
            <input id="name" name="name" value="{{ old('name', $event->name ?? '') }}" class="form-input" required maxlength="255" placeholder="Contoh: Valorant Night Cup">
            @error('name') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="form-label" for="description">Deskripsi</label>
            <textarea id="description" name="description" rows="5" class="form-input" placeholder="Informasi singkat tentang event...">{{ old('description', $event->description ?? '') }}</textarea>
            @error('description') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="form-label" for="starts_at">Mulai</label>
                <input id="starts_at" type="datetime-local" name="starts_at" value="{{ old('starts_at', isset($event) ? $event->starts_at->format('Y-m-d\TH:i') : '') }}" class="form-input" required>
                @error('starts_at') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label" for="ends_at">Selesai</label>
                <input id="ends_at" type="datetime-local" name="ends_at" value="{{ old('ends_at', isset($event) ? $event->ends_at->format('Y-m-d\TH:i') : '') }}" class="form-input" required>
                @error('ends_at') <p class="form-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="form-label" for="registration_deadline">Batas Pendaftaran</label>
                <input id="registration_deadline" type="datetime-local" name="registration_deadline" value="{{ old('registration_deadline', isset($event) && $event->registration_deadline ? $event->registration_deadline->format('Y-m-d\TH:i') : '') }}" class="form-input">
                @error('registration_deadline') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label" for="capacity">Kapasitas <span class="font-medium normal-case tracking-normal text-slate-400">(opsional)</span></label>
                <input id="capacity" type="number" min="1" name="capacity" value="{{ old('capacity', $event->capacity ?? '') }}" class="form-input" placeholder="500">
                @error('capacity') <p class="form-error">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>

    <div class="space-y-6">
        <div class="card card-body space-y-5">
            <div>
                <label class="form-label" for="game_id">Game</label>
                <select id="game_id" name="game_id" class="form-input" required>
                    <option value="">Pilih game</option>
                    @foreach ($games as $game)
                        <option value="{{ $game->id }}" @selected((string) old('game_id', $event->game_id ?? '') === (string) $game->id)>{{ $game->name }}</option>
                    @endforeach
                </select>
                @error('game_id') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="form-label" for="venue">Lokasi</label>
                <input id="venue" name="venue" value="{{ old('venue', $event->venue ?? '') }}" class="form-input" maxlength="255" placeholder="Nama gedung / venue">
                @error('venue') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="form-label" for="status">Status</label>
                <select id="status" name="status" class="form-input" required>
                    @foreach (\App\Enums\EventStatus::cases() as $status)
                        <option value="{{ $status->value }}" @selected(old('status', $event->status->value ?? 'draft') === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </select>
                @error('status') <p class="form-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="card card-body">
            <button class="btn-primary w-full py-3">{{ $editing ? 'Simpan Perubahan' : 'Buat Event' }}</button>
            <a href="{{ $editing ? route('events.show', $event) : route('events.index') }}" class="btn-secondary mt-3 w-full py-3">Batal</a>
        </div>
    </div>
</div>
