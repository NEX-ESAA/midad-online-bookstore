<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class Order extends Model
{
    public const STATUSES = ['processing', 'shipped', 'delivered', 'cancelled'];

    /** Allowed next statuses for each status. Delivered and cancelled are final. */
    public const TRANSITIONS = [
        'processing' => ['shipped', 'cancelled'],
        'shipped' => ['delivered', 'cancelled'],
        'delivered' => [],
        'cancelled' => [],
    ];

    protected $fillable = [
        'user_id', 'number', 'status', 'payment_method', 'payment_status', 'payment_reference', 'card_last4',
        'subtotal', 'shipping', 'total', 'ship_recipient', 'ship_phone', 'ship_city', 'ship_address', 'notes',
        'paid_at', 'shipped_at', 'delivered_at', 'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'shipping' => 'decimal:2',
            'total' => 'decimal:2',
            'paid_at' => 'datetime',
            'shipped_at' => 'datetime',
            'delivered_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'number';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public static function newNumber(): string
    {
        do {
            $number = 'MD-'.now()->format('ymd').'-'.random_int(1000, 9999);
        } while (static::where('number', $number)->exists());

        return $number;
    }

    public function canMoveTo(string $status): bool
    {
        return in_array($status, self::TRANSITIONS[$this->status] ?? [], true);
    }

    public function nextStatuses(): array
    {
        return self::TRANSITIONS[$this->status] ?? [];
    }

    /**
     * Move the order along processing -> shipped -> delivered, or cancel it.
     * Cancelling puts the books back in stock; delivering a cash order marks it paid.
     */
    public function transitionTo(string $status): void
    {
        if (! $this->canMoveTo($status)) {
            throw new InvalidArgumentException("Cannot move order {$this->number} from {$this->status} to {$status}.");
        }

        DB::transaction(function () use ($status) {
            $now = now();
            $changes = ['status' => $status, $status.'_at' => $now];

            if ($status === 'cancelled') {
                foreach ($this->items()->with('book')->get() as $item) {
                    if ($item->book) {
                        $item->book->increment('stock', $item->quantity);
                        $item->book->decrement('sales_count', min($item->quantity, $item->book->sales_count));
                    }
                }
                if ($this->payment_status === 'paid') {
                    $changes['payment_status'] = 'refunded';
                }
            }

            if ($status === 'delivered' && $this->payment_status === 'pending') {
                $changes['payment_status'] = 'paid';
                $changes['paid_at'] = $now;
            }

            $this->update($changes);
        });
    }

    /** Timeline steps for the tracking view: [status, reached?, timestamp]. */
    public function timeline(): array
    {
        if ($this->status === 'cancelled') {
            return [
                ['processing', true, $this->created_at],
                ['cancelled', true, $this->cancelled_at],
            ];
        }

        return [
            ['processing', true, $this->created_at],
            ['shipped', $this->shipped_at !== null, $this->shipped_at],
            ['delivered', $this->delivered_at !== null, $this->delivered_at],
        ];
    }
}
