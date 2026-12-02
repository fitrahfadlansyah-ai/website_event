<?php

namespace App\Models;

use App\Enums\AttendeeSource;
use Database\Factories\AttendeeFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Attendee extends Model
{
    /** @use HasFactory<AttendeeFactory> */
    use HasFactory;

    protected bool $ticketCreationSuppressed = false;

    protected $fillable = [
        'event_id',
        'name',
        'email',
        'phone',
        'gamer_tag',
        'source',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'source' => AttendeeSource::class,
        ];
    }

    protected function email(): Attribute
    {
        return Attribute::make(
            set: fn (?string $value): ?string => $value === null
                ? null
                : Str::lower(trim($value)),
        );
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function ticket()
    {
        return $this->hasOne(Ticket::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function suppressTicketCreation(): void
    {
        $this->ticketCreationSuppressed = true;
    }

    public function shouldCreateTicket(): bool
    {
        return ! $this->ticketCreationSuppressed;
    }
}
