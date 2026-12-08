<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Carrier extends Model
{
    use HasFactory;

    public const RATE_PER_KG_USD = [
        'AIR' => 8.50,
        'LAND' => 3.00,
        'SEA' => 1.50,
    ];

    protected $fillable = [
        'code',
        'name',
        'type',
        'contact_email',
        'contact_phone',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function shipments(): HasMany
    {
        return $this->hasMany(Shipment::class);
    }

    /**
     * Get standard freight rate per kg (USD) based on transport mode.
     */
    public function getRatePerKg(): float
    {
        return self::RATE_PER_KG_USD[$this->type] ?? 3.00;
    }
}
