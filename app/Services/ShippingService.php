<?php

namespace App\Services;

use App\Models\Shipment;

class ShippingService
{
    /**
     * Hitung estimasi pengiriman lengkap secara transparan
     */
    public static function calculateEstimate(
        string $originCity,
        string $destinationCity,
        string $serviceType,
        float $actualWeight,
        float $length,
        float $width,
        float $height
    ): array {
        $actualWeight = max(0.1, $actualWeight);
        $length = max(1.0, $length);
        $width = max(1.0, $width);
        $height = max(1.0, $height);

        // 1. Berat volumetrik
        $volumetricWeight = Shipment::calculateVolumetric($length, $width, $height);

        // 2. Berat ditagihkan
        $chargeableWeight = Shipment::calculateChargeable($actualWeight, $volumetricWeight);

        // 3. Tarif per kg
        $ratePerKg = self::getRate($originCity, $destinationCity, $serviceType);

        // 4. Total biaya pengiriman
        $totalCost = $chargeableWeight * $ratePerKg;

        return [
            'origin' => $originCity,
            'destination' => $destinationCity,
            'service_type' => $serviceType,
            'actual_weight' => round($actualWeight, 2),
            'length' => round($length, 2),
            'width' => round($width, 2),
            'height' => round($height, 2),
            'volumetric_weight' => round($volumetricWeight, 2),
            'chargeable_weight' => round($chargeableWeight, 2),
            'rate_per_kg' => $ratePerKg,
            'total_cost' => $totalCost,
            'formula_text' => "{$length} × {$width} × {$height} / 6000 = {$volumetricWeight} kg volumetrik",
            'chargeable_text' => "Pembulatan ke atas dari berat terbesar: {$chargeableWeight} kg",
            'calculation_text' => "{$chargeableWeight} kg × Rp" . number_format($ratePerKg, 0, ',', '.') . " = Rp" . number_format($totalCost, 0, ',', '.'),
        ];
    }

    /**
     * Ambil tarif zona berdasarkan asal, tujuan, dan layanan
     */
    public static function getRate(string $origin, string $destination, string $serviceType): float
    {
        $normalizedService = strtolower(str_replace([' ', '-'], '_', $serviceType));
        $zoneKey = "{$origin}-{$destination}";
        $reverseZoneKey = "{$destination}-{$origin}";

        $rates = config("kirimcepat.zone_rates.{$zoneKey}")
            ?? config("kirimcepat.zone_rates.{$reverseZoneKey}")
            ?? config("kirimcepat.zone_rates.default");

        if (isset($rates[$normalizedService])) {
            return (float) $rates[$normalizedService];
        }

        $serviceConfig = config("kirimcepat.services.{$normalizedService}");
        return (float) ($serviceConfig['base_rate_per_kg'] ?? 8000);
    }
}

