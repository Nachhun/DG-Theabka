<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Guest extends Model
{
    protected $fillable = [
        'event_id',
        'prefix',
        'full_name',
        'group_name',
        'phone',
        'max_pax',
        'invite_token',
        'send_status',
        'sent_at',
        'opened_at',
        'open_count',
        'checked_in_at',
    ];

    protected function casts(): array
    {
        return [
            'max_pax' => 'integer',
            'open_count' => 'integer',
            'sent_at' => 'datetime',
            'opened_at' => 'datetime',
            'checked_in_at' => 'datetime',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(InvitationEvent::class, 'event_id');
    }

    public function rsvp(): HasOne
    {
        return $this->hasOne(Rsvp::class, 'guest_id');
    }
}
