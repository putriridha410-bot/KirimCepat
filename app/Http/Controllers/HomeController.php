<?php

namespace App\Http\Controllers;

use App\Services\ShippingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Tampilkan Halaman Beranda Publik (Halaman 4 PDF)
     */
    public function index(): View
    {
        $cities = config('kirimcepat.cities', [
            'Surabaya', 'Malang', 'Sidoarjo', 'Gresik', 'Mojokerto',
            'Kediri', 'Jember', 'Batu', 'Pasuruan', 'Probolinggo'
        ]);

        $services = config('kirimcepat.services', []);

        return view('welcome', compact('cities', 'services'));
    }

    /**
     * Endpoint API / AJAX Cek Ongkir Cepat di Beranda
     */
    public function checkRate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'origin' => ['required', 'string'],
            'destination' => ['required', 'string'],
            'weight' => ['required', 'numeric', 'min:0.1'],
        ]);

        $origin = $validated['origin'];
        $destination = $validated['destination'];
        $weight = (float) $validated['weight'];

        // Hitung estimasi untuk ketiga jenis layanan
        $results = [];
        $services = config('kirimcepat.services', []);

        foreach ($services as $key => $service) {
            $estimate = ShippingService::calculateEstimate(
                $origin,
                $destination,
                $service['name'],
                $weight,
                20, 20, 15 // Dimensi standar estimasi awal
            );

            $results[] = [
                'service_key' => $key,
                'name' => $service['name'],
                'badge' => $service['badge'] ?? null,
                'estimate_days' => $service['estimate'] ?? $service['estimated_days'] ?? '1–2 hari',
                'total_cost' => $estimate['total_cost'],
                'formatted_cost' => 'Rp' . number_format($estimate['total_cost'], 0, ',', '.'),
            ];
        }

        return response()->json([
            'success' => true,
            'origin' => $origin,
            'destination' => $destination,
            'weight' => $weight,
            'rates' => $results,
        ]);
    }
}
