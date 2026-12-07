<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
    use HasFactory, SoftDeletes;

    public const TYPE_DEPOSIT = 'deposit';
    public const TYPE_RENT = 'rent';

    public const STATUS_PENDING = 'pending';
    public const STATUS_PAID = 'paid';
    public const STATUS_REFUNDED = 'refunded';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'guest_name',
        'guest_gstin',
        'guest_address',
        'guest_desk_count',
        'booking_id',
        'type',
        'gst_enabled',
        'amount',
        'status',
        'method',
        'paid_at',
        'period_start',
        'period_end',
        'notes',
        'documents',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'gst_enabled' => 'boolean',
            'amount' => 'decimal:2',
            'paid_at' => 'datetime',
            'period_start' => 'date:Y-m-d',
            'period_end' => 'date:Y-m-d',
            'guest_desk_count' => 'integer',
            'documents' => 'array',
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getDocumentsAttribute($value): array
    {
        if (is_null($value)) {
            return [];
        }
        $decoded = is_string($value) ? json_decode($value, true) : $value;

        return User::normalizeDocumentsArray($decoded ?? []);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function invoice(): HasOne
    {
        return $this->hasOne(Invoice::class);
    }
}
