<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class MessageThread extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';
    public const STATUS_ACCEPTED = 'accepted';
    public const STATUS_DECLINED = 'declined';
    public const STATUS_RESOLVED = 'resolved';

    public const TYPE_SPECIAL_ORDER = 'special_order';
    public const TYPE_TECHNICAL_SUPPORT = 'technical_support';

    protected $fillable = [
        'customer_id',
        'special_order_submission_key',
        'accepted_by',
        'declined_by',
        'resolved_by',
        'subject',
        'type',
        'status',
        'decline_reason',
        'resolution_note',
        'customer_read_at',
        'admin_read_at',
        'accepted_at',
        'declined_at',
        'resolved_at',
        'last_message_at',
    ];

    protected function casts(): array
    {
        return [
            'customer_read_at' => 'datetime',
            'admin_read_at' => 'datetime',
            'accepted_at' => 'datetime',
            'declined_at' => 'datetime',
            'resolved_at' => 'datetime',
            'last_message_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function acceptedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'accepted_by');
    }

    public function declinedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'declined_by');
    }

    public function resolvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(MessageThreadMessage::class);
    }

    public function latestMessage(): HasOne
    {
        return $this->hasOne(MessageThreadMessage::class)->latestOfMany();
    }

    public function isDeclined(): bool
    {
        return $this->status === self::STATUS_DECLINED;
    }

    public function isAccepted(): bool
    {
        return $this->status === self::STATUS_ACCEPTED;
    }

    public function isResolved(): bool
    {
        return $this->status === self::STATUS_RESOLVED;
    }

    public function isSupport(): bool
    {
        return $this->type === self::TYPE_TECHNICAL_SUPPORT;
    }

    public function customerUnreadCount(): int
    {
        return $this->messages()
            ->where('sender_id', '!=', $this->customer_id)
            ->when($this->customer_read_at, fn ($query) => $query->where('created_at', '>', $this->customer_read_at))
            ->count();
    }

    public function adminUnreadCount(): int
    {
        return $this->messages()
            ->where('sender_id', $this->customer_id)
            ->when($this->admin_read_at, fn ($query) => $query->where('created_at', '>', $this->admin_read_at))
            ->count();
    }
}
