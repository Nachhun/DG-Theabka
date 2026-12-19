<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InvitationEvent extends Model
{
    protected $table = 'events';

    protected $fillable = [
        'user_id',
        'template_id',
        'title',
        'slug',
        'event_type',
        'host_line',
        'wedding_details',
        'event_date',
        'venue_name',
        'venue_address',
        'map_url',
        'greeting_text',
        'message_template',
        'schedule',
        'khqr_gift',
        'gallery_images',
        'bg_music_url',
        'telegram_bot_token',
        'telegram_chat_id',
        'status',
        'is_paid',
        'plan_code',
    ];

    protected function casts(): array
    {
        return [
            'wedding_details' => 'array',
            'schedule' => 'array',
            'khqr_gift' => 'array',
            'gallery_images' => 'array',
            'is_paid' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(InvitationTemplate::class, 'template_id')->withTrashed();
    }

    public function guests(): HasMany
    {
        return $this->hasMany(Guest::class, 'event_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'event_id');
    }
}
