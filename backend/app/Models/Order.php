<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    protected $fillable = [
        'order_code',
        'user_id',
        'event_id',
        'plan_code',
        'amount_usd',
        'payment_method',
        'payment_slip_url',
        'transaction_ref',
        'status',
        'admin_note',
        'approved_by',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'amount_usd' => 'float',
            'approved_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(InvitationEvent::class, 'event_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function toApiArray(): array
    {
        return [
            'id' => $this->id,
            'orderCode' => $this->order_code,
            'userId' => $this->user_id,
            'userName' => $this->user?->name,
            'userEmail' => $this->user?->email,
            'userPhone' => $this->user?->phone,
            'eventId' => $this->event_id,
            'eventTitle' => $this->event?->title,
            'eventSlug' => $this->event?->slug,
            'planCode' => $this->plan_code,
            'amountUsd' => (float) $this->amount_usd,
            'paymentMethod' => $this->payment_method,
            'paymentSlipUrl' => $this->payment_slip_url,
            'transactionRef' => $this->transaction_ref,
            'status' => $this->status,
            'adminNote' => $this->admin_note,
            'approvedBy' => $this->approver?->name,
            'approvedAt' => $this->approved_at?->toIso8601String(),
            'createdAt' => $this->created_at?->toIso8601String(),
        ];
    }
}
