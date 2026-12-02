<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AttendeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('email')) {
            $this->merge([
                'email' => Str::lower(trim((string) $this->input('email'))),
            ]);
        }
    }

    public function rules(): array
    {
        $event = $this->route('event');
        $attendee = $this->route('attendee');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:190',
                Rule::unique('attendees', 'email')
                    ->where('event_id', $event?->id)
                    ->ignore($attendee?->id),
            ],
            'phone' => ['nullable', 'string', 'max:50'],
            'gamer_tag' => ['nullable', 'string', 'max:100'],
        ];
    }
}
