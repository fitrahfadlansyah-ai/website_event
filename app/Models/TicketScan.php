<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketScan extends Model
{
    protected $fillable = [
        'ticket_id',
        'scanned_by',
        'action',
        'scanned_at',
        'ip_address',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'scanned_at' => 'datetime',
        ];
    }

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function scanner()
    {
        return $this->belongsTo(User::class, 'scanned_by');
    }
}
