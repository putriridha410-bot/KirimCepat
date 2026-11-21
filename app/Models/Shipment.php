<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Shipment extends Model
{
    use HasFactory;

    public const STATUS_DIBUAT = 'DIBUAT';

    public const STATUS_DIJEMPUT = 'DIJEMPUT';

    public const STATUS_TRANSIT = 'TRANSIT';

    public const STATUS_DIANTAR = 'DIANTAR';

    public const STATUS_DITERIMA = 'DITERIMA';

    public const STATUS_SEQUENCE = [
        self::STATUS_DIBUAT => 1,
        self::STATUS_DIJEMPUT => 2,
        self::STATUS_TRANSIT => 3,
        self::STATUS_DIANTAR => 4,
        self::STATUS_DITERIMA => 5,
    ];

    protected $fillable = [
        'user_id',
        'courier_id',
        'tracking_number',
        'sender_name',
        'sender_phone',
        'sender_address',
        'sender_city',
        'recipient_name',
        'recipient_phone',
        'recipient_address',
        'recipient_city',
        'actual_weight',
        'length',
        'width',
        'height',
        'volumetric_weight',
        'chargeable_weight',
        'service_type',
        'shipping_cost',
        'status',
        'pickup_schedule',
        'estimated_delivery',
    ];

    protected function casts(): array
    {
        return [
            'actual_weight' => 'decimal:2',
            'length' => 'decimal:2',
            'width' => 'decimal:2',
            'height' => 'decimal:2',
            'volumetric_weight' => 'decimal:2',
            'chargeable_weight' => 'decimal:2',
            'shipping_cost' => 'decimal:2',
            'pickup_schedule' => 'datetime',
            'estimated_delivery' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function courier(): BelongsTo
    {
        return $this->belongsTo(Courier::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(ShipmentLog::class)->orderBy('created_at', 'asc');
    }

    /**
     * Hitung berat volumetrik: (Panjang × Lebar × Tinggi) / 6000
     */
    public static function calculateVolumetric(float $length, float $width, float $height): float
    {
        return round(($length * $width * $height) / 6000, 2);
    }

    /**
     * Hitung berat ditagihkan: Pembulatan ke atas (ceil) dari nilai terbesar antara aktual dan volumetrik
     */
    public static function calculateChargeable(float $actualWeight, float $volumetricWeight): float
    {
        $max = max($actualWeight, $volumetricWeight);

        return (float) ceil($max);
    }

    /**
     * Menghasilkan nomor resi unik aman: format KC + YYYYMMDD + 6 digit urut
     */
    public static function generateTrackingNumber(): string
    {
        $today = Carbon::now()->format('Ymd');
        $prefix = "KC{$today}";

        return DB::transaction(function () use ($prefix) {
            $latest = self::where('tracking_number', 'LIKE', "{$prefix}%")
                ->lockForUpdate()
                ->orderBy('tracking_number', 'desc')
                ->first();

            $sequence = 1;
            if ($latest && preg_match('/^KC\d{8}(\d{6})$/', $latest->tracking_number, $matches)) {
                $sequence = (int) $matches[1] + 1;
            }

            return $prefix.str_pad((string) $sequence, 6, '0', STR_PAD_LEFT);
        });
    }

    /**
     * Cek apakah status berikutnya valid (hanya boleh maju satu tahap secara berurutan)
     */
    public function canTransitionTo(string $newStatus): bool
    {
        $currentRank = self::STATUS_SEQUENCE[$this->status] ?? 0;
        $nextRank = self::STATUS_SEQUENCE[$newStatus] ?? 0;

        return $nextRank === ($currentRank + 1);
    }

    /**
     * Mendapatkan status berikutnya yang diperbolehkan
     */
    public function getNextStatus(): ?string
    {
        $currentRank = self::STATUS_SEQUENCE[$this->status] ?? 0;
        foreach (self::STATUS_SEQUENCE as $status => $rank) {
            if ($rank === $currentRank + 1) {
                return $status;
            }
        }

        return null;
    }
}
