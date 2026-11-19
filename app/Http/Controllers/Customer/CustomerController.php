<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Models\ShipmentLog;
use App\Services\ShippingService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CustomerController extends Controller
{
    /**
     * Dashboard Pelanggan (Halaman 5 PDF)
     */
    public function dashboard(): View
    {
        $user = Auth::user();

        // 3 Kartu Statistik
        $totalShipments = $user->shipments()->count();
        $activeShipments = $user->shipments()->whereNotIn('status', [Shipment::STATUS_DITERIMA])->count();
        $completedShipments = $user->shipments()->where('status', Shipment::STATUS_DITERIMA)->count();

        // Paket Aktif Terbaru untuk Widget Pantau Paket Horizontal
        $activeShipment = $user->shipments()
            ->with(['logs', 'courier'])
            ->whereNotIn('status', [Shipment::STATUS_DITERIMA])
            ->latest()
            ->first();

        // Riwayat Pengiriman Terbaru (5 baris)
        $recentShipments = $user->shipments()
            ->latest()
            ->take(5)
            ->get();

        $defaultCities = [
            'Surabaya', 'Malang', 'Sidoarjo', 'Gresik', 'Mojokerto',
            'Pasuruan', 'Probolinggo', 'Kediri', 'Blitar', 'Madiun',
            'Jember', 'Banyuwangi', 'Batu', 'Tuban', 'Lamongan',
            'Bojonegoro', 'Jombang', 'Tulungagung', 'Lumajang'
        ];
        $cities = config('kirimcepat.cities', $defaultCities) ?: $defaultCities;
        $services = config('kirimcepat.services', []);

        return view('customer.dashboard', compact(
            'totalShipments',
            'activeShipments',
            'completedShipments',
            'activeShipment',
            'recentShipments',
            'cities',
            'services'
        ));
    }

    /**
     * Riwayat Pengiriman Pelanggan (Halaman 7 PDF)
     */
    public function shipments(Request $request): View
    {
        $user = Auth::user();

        $query = $user->shipments()->latest();

        // Filter Status Tab
        $statusFilter = $request->input('status');
        if ($statusFilter && in_array(strtoupper($statusFilter), [
            Shipment::STATUS_DIBUAT,
            Shipment::STATUS_DIJEMPUT,
            Shipment::STATUS_TRANSIT,
            Shipment::STATUS_DIANTAR,
            Shipment::STATUS_DITERIMA,
        ])) {
            $query->where('status', strtoupper($statusFilter));
        }

        // Filter Pencarian (Resi atau Nama Penerima)
        if ($keyword = $request->input('search')) {
            $query->where(function ($q) use ($keyword) {
                $q->where('tracking_number', 'LIKE', "%{$keyword}%")
                  ->orWhere('recipient_name', 'LIKE', "%{$keyword}%");
            });
        }

        // Filter Kota Tujuan
        if ($destination = $request->input('destination')) {
            $query->where('recipient_city', $destination);
        }

        // Filter Tanggal
        if ($date = $request->input('date')) {
            $query->whereDate('created_at', $date);
        }

        $shipments = $query->paginate(8)->withQueryString();

        // Hitung total untuk tabs status
        $statusCounts = [
            'all' => $user->shipments()->count(),
            'dibuat' => $user->shipments()->where('status', Shipment::STATUS_DIBUAT)->count(),
            'dijemput' => $user->shipments()->where('status', Shipment::STATUS_DIJEMPUT)->count(),
            'transit' => $user->shipments()->where('status', Shipment::STATUS_TRANSIT)->count(),
            'diantar' => $user->shipments()->where('status', Shipment::STATUS_DIANTAR)->count(),
            'diterima' => $user->shipments()->where('status', Shipment::STATUS_DITERIMA)->count(),
        ];

        $totalShipments = $statusCounts['all'];
        $activeShipments = $user->shipments()->whereNotIn('status', [Shipment::STATUS_DITERIMA])->count();
        $completedShipments = $statusCounts['diterima'];

        $defaultCities = [
            'Surabaya', 'Malang', 'Sidoarjo', 'Gresik', 'Mojokerto',
            'Pasuruan', 'Probolinggo', 'Kediri', 'Blitar', 'Madiun',
            'Jember', 'Banyuwangi', 'Batu', 'Tuban', 'Lamongan',
            'Bojonegoro', 'Jombang', 'Tulungagung', 'Lumajang'
        ];
        $cities = config('kirimcepat.cities', $defaultCities) ?: $defaultCities;

        return view('customer.shipments.index', compact(
            'shipments',
            'statusCounts',
            'totalShipments',
            'activeShipments',
            'completedShipments',
            'cities',
            'statusFilter'
        ));
    }

    /**
     * Formulir Buat Pengiriman (Halaman 6 PDF)
     */
    public function create(): View
    {
        $user = Auth::user();
        $defaultCities = [
            'Surabaya', 'Malang', 'Sidoarjo', 'Gresik', 'Mojokerto',
            'Pasuruan', 'Probolinggo', 'Kediri', 'Blitar', 'Madiun',
            'Jember', 'Banyuwangi', 'Batu', 'Tuban', 'Lamongan',
            'Bojonegoro', 'Jombang', 'Tulungagung', 'Lumajang'
        ];
        $cities = config('kirimcepat.cities', $defaultCities) ?: $defaultCities;
        $services = config('kirimcepat.services', []);

        return view('customer.shipments.create', compact('user', 'cities', 'services'));
    }

    /**
     * Simpan Pengiriman Baru & Buat Resi Unik
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'sender_name' => ['required', 'string', 'max:255'],
            'sender_phone' => ['required', 'string', 'max:25'],
            'sender_address' => ['required', 'string'],
            'sender_city' => ['required', 'string'],
            'recipient_name' => ['required', 'string', 'max:255'],
            'recipient_phone' => ['required', 'string', 'max:25'],
            'recipient_address' => ['required', 'string'],
            'recipient_city' => ['required', 'string'],
            'actual_weight' => ['required', 'numeric', 'min:0.1'],
            'length' => ['required', 'numeric', 'min:1'],
            'width' => ['required', 'numeric', 'min:1'],
            'height' => ['required', 'numeric', 'min:1'],
            'service_type' => ['required', 'string'],
            'pickup_schedule' => ['nullable', 'date'],
        ]);

        $calculation = ShippingService::calculateEstimate(
            $validated['sender_city'],
            $validated['recipient_city'],
            $validated['service_type'],
            (float) $validated['actual_weight'],
            (float) $validated['length'],
            (float) $validated['width'],
            (float) $validated['height']
        );

        $shipment = DB::transaction(function () use ($validated, $calculation) {
            $trackingNumber = Shipment::generateTrackingNumber();

            $newShipment = Shipment::create([
                'user_id' => Auth::id(),
                'courier_id' => null,
                'tracking_number' => $trackingNumber,
                'sender_name' => $validated['sender_name'],
                'sender_phone' => $validated['sender_phone'],
                'sender_address' => $validated['sender_address'],
                'sender_city' => $validated['sender_city'],
                'recipient_name' => $validated['recipient_name'],
                'recipient_phone' => $validated['recipient_phone'],
                'recipient_address' => $validated['recipient_address'],
                'recipient_city' => $validated['recipient_city'],
                'actual_weight' => $calculation['actual_weight'],
                'length' => $calculation['length'],
                'width' => $calculation['width'],
                'height' => $calculation['height'],
                'volumetric_weight' => $calculation['volumetric_weight'],
                'chargeable_weight' => $calculation['chargeable_weight'],
                'service_type' => $validated['service_type'],
                'shipping_cost' => $calculation['total_cost'],
                'status' => Shipment::STATUS_DIBUAT,
                'pickup_schedule' => $validated['pickup_schedule'] ?? now()->addHours(2),
                'estimated_delivery' => now()->addDays(2),
            ]);

            // Buat catatan log awal status 'DIBUAT'
            ShipmentLog::create([
                'shipment_id' => $newShipment->id,
                'status' => Shipment::STATUS_DIBUAT,
                'location' => $validated['sender_city'],
                'description' => 'Pesanan berhasil dibuat oleh pengirim.',
                'updated_by' => null,
            ]);

            return $newShipment;
        });

        return redirect()->route('customer.shipments.index')
            ->with('success', "Pengiriman berhasil dibuat! Nomor resi Anda: {$shipment->tracking_number}. Paket sedang menunggu kurir.");
    }
}
