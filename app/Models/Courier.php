<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Courier extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'service_area',
        'status', // 'Tersedia', 'Di jalan', 'Tidak aktif'
    ];

    public function shipments(): HasMany
    {
        return $this->hasMany(Shipment::class);
    }

    public function activeShipments(): HasMany
    {
        return $this->hasMany(Shipment::class)->whereNotIn('status', ['DITERIMA']);
    }
}

