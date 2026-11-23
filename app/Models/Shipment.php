<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Shipment extends Model
{
    use HasFactory, SoftDeletes;

    // Allowed status transitions (State Machine)
    public const STATUS_CREATED = 'CREATED';
    public const STATUS_BOOKED = 'BOOKED';
    public const STATUS_PICKED_UP = 'PICKED_UP';
    public const STATUS_IN_TRANSIT = 'IN_TRANSIT';
    public const STATUS_DELIVERED = 'DELIVERED';

    public const VALID_TRANSITIONS = [
        self::STATUS_CREATED => [self::STATUS_BOOKED],
        self::STATUS_BOOKED => [self::STATUS_PICKED_UP],
        self::STATUS_PICKED_UP => [self::STATUS_IN_TRANSIT],
        self::STATUS_IN_TRANSIT => [self::STATUS_DELIVERED],
        self::STATUS_DELIVERED => [], // Terminal state, cannot transition further
    ];

    protected $fillable = [
        'tracking_number',
        'reference_number',
        'customer_id',
        'carrier_id',
        'origin_location_id',
        'destination_location_id',
        'cargo_type',
        'total_weight_kg',
        'total_volume_cbm',
        'status',
        'expected_departure',
        'expected_arrival',
        'actual_departure',
        'actual_arrival',
        'estimated_arrival',
        'is_delayed',
        'delay_hours',
        'delay_severity',
        'current_latitude',
        'current_longitude',
        'current_location_name',
        'notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'expected_departure' => 'datetime',
            'expected_arrival' => 'datetime',
            'actual_departure' => 'datetime',
            'actual_arrival' => 'datetime',
            'estimated_arrival' => 'datetime',
            'is_delayed' => 'boolean',
            'delay_hours' => 'float',
            'total_weight_kg' => 'float',
            'total_volume_cbm' => 'float',
            'current_latitude' => 'float',
            'current_longitude' => 'float',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function carrier(): BelongsTo
    {
        return $this->belongsTo(Carrier::class);
    }

    public function origin(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'origin_location_id');
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'destination_location_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ShipmentItem::class);
    }

    public function trackingEvents(): HasMany
    {
        return $this->hasMany(TrackingEvent::class)->orderBy('recorded_at', 'asc');
    }

    public function latestTrackingEvent(): HasOne
    {
        return $this->hasOne(TrackingEvent::class)->latestOfMany('recorded_at');
    }

    public function exceptions(): HasMany
    {
        return $this->hasMany(ShipmentException::class)->latest('detected_at');
    }

    public function openExceptions(): HasMany
    {
        return $this->hasMany(ShipmentException::class)->whereIn('status', ['OPEN', 'INVESTIGATING']);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    /**
     * Scope for access control
     */
    public function scopeForUser(Builder $query, ?User $user = null): Builder
    {
        $user = $user ?? auth()->user();
        if (!$user) {
            return $query->whereRaw('1 = 0');
        }

        if ($user->isAdmin() || $user->isStaff()) {
            return $query;
        }

        return $query->where('customer_id', $user->id);
    }

    public function scopeDelayed(Builder $query): Builder
    {
        return $query->where('is_delayed', true);
    }

    public function scopeByStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    public function isTerminal(): bool
    {
        return $this->status === self::STATUS_DELIVERED;
    }

    public function isDelivered(): bool
    {
        return $this->status === self::STATUS_DELIVERED;
    }

    public function isInTransit(): bool
    {
        return $this->status === self::STATUS_IN_TRANSIT;
    }

    public function canTransitionTo(string $newStatus): bool
    {
        if ($this->status === $newStatus) {
            return true;
        }

        $allowed = self::VALID_TRANSITIONS[$this->status] ?? [];
        return in_array($newStatus, $allowed, true);
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_CREATED => 'bg-stone-100 text-stone-700 border-stone-200',
            self::STATUS_BOOKED => 'bg-blue-50 text-blue-700 border-blue-200',
            self::STATUS_PICKED_UP => 'bg-amber-50 text-amber-700 border-amber-200',
            self::STATUS_IN_TRANSIT => 'bg-orange-50 text-orange-700 border-orange-200',
            self::STATUS_DELIVERED => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            default => 'bg-stone-100 text-stone-700 border-stone-200',
        };
    }

    public function getDelayBadgeClassAttribute(): string
    {
        return match ($this->delay_severity) {
            'LOW' => 'bg-yellow-50 text-yellow-800 border-yellow-200',
            'MEDIUM' => 'bg-amber-100 text-amber-900 border-amber-300',
            'HIGH' => 'bg-red-50 text-red-700 border-red-200',
            default => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        };
    }
}
