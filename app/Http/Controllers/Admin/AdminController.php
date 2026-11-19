<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Courier;
use App\Models\Shipment;
use App\Models\ShipmentLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminController extends Controller
{
    /**
     * Halaman 9 PDF: Dashboard Operasional Admin
     */
    public function dashboard(Request $request)
    {
        $today = Carbon::today();

        // 4 KPI Utama
        $todayShipments = Shipment::whereDate('created_at', $today)->count();
        $activeShipments = Shipment::whereNotIn('status', [Shipment::STATUS_DITERIMA])->count();
        $deliveredShipments = Shipment::where('status', Shipment::STATUS_DITERIMA)->count();
        $todayRevenue = Shipment::whereDate('created_at', $today)->sum('shipping_cost');

        // Total pengiriman keseluruhan untuk persentase
        $totalAll = Shipment::count();

        // Data Grafik Volume 7 Hari Terakhir
        $chartDays = [];
        $chartVolumes = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $dayName = $date->translatedFormat('d M');
            $count = Shipment::whereDate('created_at', $date)->count();
            $chartDays[] = $dayName;
            $chartVolumes[] = $count;
        }

        // Distribusi Status Pengiriman
        $statusCounts = [
            Shipment::STATUS_DIBUAT => Shipment::where('status', Shipment::STATUS_DIBUAT)->count(),
            Shipment::STATUS_DIJEMPUT => Shipment::where('status', Shipment::STATUS_DIJEMPUT)->count(),
            Shipment::STATUS_TRANSIT => Shipment::where('status', Shipment::STATUS_TRANSIT)->count(),
            Shipment::STATUS_DIANTAR => Shipment::where('status', Shipment::STATUS_DIANTAR)->count(),
            Shipment::STATUS_DITERIMA => Shipment::where('status', Shipment::STATUS_DITERIMA)->count(),
        ];

        // Tabel Monitoring Pengiriman
        $query = Shipment::with(['courier', 'user'])->latest();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('tracking_number', 'LIKE', "%{$s}%")
                    ->orWhere('sender_name', 'LIKE', "%{$s}%")
                    ->orWhere('recipient_name', 'LIKE', "%{$s}%")
                    ->orWhere('recipient_city', 'LIKE', "%{$s}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $shipments = $query->paginate(8)->withQueryString();

        // Data untuk Dropdown & Penugasan
        $availableCouriers = Courier::whereIn('status', ['Tersedia', 'Di jalan'])->get();
        $unassignedShipments = Shipment::whereNull('courier_id')
            ->whereNotIn('status', [Shipment::STATUS_DITERIMA])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'todayShipments',
            'activeShipments',
            'deliveredShipments',
            'todayRevenue',
            'totalAll',
            'chartDays',
            'chartVolumes',
            'statusCounts',
            'shipments',
            'availableCouriers',
            'unassignedShipments'
        ));
    }

    /**
     * Halaman 10 PDF: Manajemen Seluruh Pengiriman
     */
    public function shipments(Request $request)
    {
        $query = Shipment::with(['courier', 'user'])->latest();

        // Filter Pencarian
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('tracking_number', 'LIKE', "%{$s}%")
                    ->orWhere('sender_name', 'LIKE', "%{$s}%")
                    ->orWhere('recipient_name', 'LIKE', "%{$s}%")
                    ->orWhere('sender_city', 'LIKE', "%{$s}%")
                    ->orWhere('recipient_city', 'LIKE', "%{$s}%");
            });
        }

        // Filter Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter Layanan
        if ($request->filled('service_type')) {
            $query->where('service_type', $request->service_type);
        }

        // Filter Kurir
        if ($request->filled('courier_id')) {
            if ($request->courier_id === 'unassigned') {
                $query->whereNull('courier_id');
            } else {
                $query->where('courier_id', $request->courier_id);
            }
        }

        // Filter Rentang Tanggal
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $shipments = $query->paginate(12)->withQueryString();

        // Data kurir dan statistik filter
        $couriers = Courier::all();
        $totalShipments = Shipment::count();
        $activeShipments = Shipment::whereNotIn('status', [Shipment::STATUS_DITERIMA])->count();
        $deliveredShipments = Shipment::where('status', Shipment::STATUS_DITERIMA)->count();
        $unassignedCount = Shipment::whereNull('courier_id')->count();

        return view('admin.shipments.index', compact(
            'shipments',
            'couriers',
            'totalShipments',
            'activeShipments',
            'deliveredShipments',
            'unassignedCount'
        ));
    }

    /**
     * Update Status Pengiriman (Validasi Transisi Berurutan)
     */
    public function updateStatus(Request $request, Shipment $shipment)
    {
        $request->validate([
            'status' => 'required|in:DIBUAT,DIJEMPUT,TRANSIT,DIANTAR,DITERIMA',
            'location' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
        ]);

        $newStatus = $request->status;

        // 1. Cek apakah urutan transisi valid
        if (!$shipment->canTransitionTo($newStatus)) {
            return back()->with('error', "Status tidak dapat diubah dari {$shipment->status} ke {$newStatus}. Transisi status harus berurutan: DIBUAT → DIJEMPUT → TRANSIT → DIANTAR → DITERIMA.");
        }

        // 2. Transisi ke DIANTAR wajib memiliki kurir
        if ($newStatus === Shipment::STATUS_DIANTAR && empty($shipment->courier_id)) {
            return back()->with('error', "Tidak dapat mengubah status menjadi DIANTAR sebelum kurir ditugaskan ke resi {$shipment->tracking_number}. Silakan tugaskan kurir terlebih dahulu.");
        }

        DB::transaction(function () use ($shipment, $newStatus, $request) {
            $oldStatus = $shipment->status;
            $shipment->update(['status' => $newStatus]);

            $desc = $request->description;
            if (empty($desc)) {
                $desc = match ($newStatus) {
                    Shipment::STATUS_DIJEMPUT => 'Paket telah dijemput oleh kurir dari alamat pengirim.',
                    Shipment::STATUS_TRANSIT => 'Paket sedang dalam perjalanan transit antar-hub logistik.',
                    Shipment::STATUS_DIANTAR => 'Paket sedang dibawa kurir untuk diantar ke alamat penerima.',
                    Shipment::STATUS_DITERIMA => 'Paket telah berhasil diterima oleh penerima.',
                    default => "Status diperbarui dari {$oldStatus} ke {$newStatus} oleh admin.",
                };
            }

            ShipmentLog::create([
                'shipment_id' => $shipment->id,
                'status' => $newStatus,
                'location' => $request->location,
                'description' => $desc,
                'updated_by' => auth()->id(),
            ]);
        });

        return back()->with('success', "Status resi {$shipment->tracking_number} berhasil diperbarui menjadi {$newStatus}.");
    }

    /**
     * Penugasan Kurir ke Pengiriman
     */
    public function assignCourier(Request $request, Shipment $shipment)
    {
        $request->validate([
            'courier_id' => 'required|exists:couriers,id',
        ]);

        $courier = Courier::findOrFail($request->courier_id);

        if ($courier->status === 'Tidak aktif') {
            return back()->with('error', "Kurir {$courier->name} sedang tidak aktif dan tidak dapat menerima penugasan baru.");
        }

        DB::transaction(function () use ($shipment, $courier) {
            $shipment->update(['courier_id' => $courier->id]);

            ShipmentLog::create([
                'shipment_id' => $shipment->id,
                'status' => $shipment->status,
                'location' => $courier->service_area ?: 'Hub Utama',
                'description' => "Kurir ditugaskan: {$courier->name} ({$courier->phone}).",
                'updated_by' => auth()->id(),
            ]);
        });

        return back()->with('success', "Kurir {$courier->name} berhasil ditugaskan untuk resi {$shipment->tracking_number}.");
    }

    /**
     * Halaman 11 PDF: Laporan Pengiriman
     */
    public function reports(Request $request)
    {
        $range = $request->get('range', '7days');
        $now = Carbon::now();

        $startDate = match ($range) {
            'today' => Carbon::today(),
            '30days' => Carbon::today()->subDays(29),
            'this_month' => Carbon::now()->startOfMonth(),
            default => Carbon::today()->subDays(6), // 7days
        };

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $startDate = Carbon::parse($request->start_date)->startOfDay();
            $endDate = Carbon::parse($request->end_date)->endOfDay();
        } else {
            $endDate = Carbon::today()->endOfDay();
        }

        // Query pengiriman dalam rentang
        $shipmentsInRange = Shipment::whereBetween('created_at', [$startDate, $endDate])->get();

        $totalCount = $shipmentsInRange->count();
        $totalRevenue = $shipmentsInRange->sum('shipping_cost');
        $deliveredCount = $shipmentsInRange->where('status', Shipment::STATUS_DITERIMA)->count();
        $inProgressCount = $totalCount - $deliveredCount;
        $successRate = $totalCount > 0 ? round(($deliveredCount / $totalCount) * 100, 1) : 0;

        // Rekapitulasi Harian
        $dailyData = [];
        $current = $startDate->copy()->startOfDay();
        $end = $endDate->copy()->startOfDay();

        while ($current->lte($end)) {
            $dateString = $current->toDateString();
            $dayShipments = $shipmentsInRange->filter(function ($s) use ($dateString) {
                return $s->created_at->toDateString() === $dateString;
            });

            $dayTotal = $dayShipments->count();
            $dayDelivered = $dayShipments->where('status', Shipment::STATUS_DITERIMA)->count();
            $dayProgress = $dayTotal - $dayDelivered;
            $dayRevenue = $dayShipments->sum('shipping_cost');
            $dayRate = $dayTotal > 0 ? round(($dayDelivered / $dayTotal) * 100, 1) : 0;

            $dailyData[] = [
                'date' => $current->translatedFormat('d M Y'),
                'raw_date' => $dateString,
                'total' => $dayTotal,
                'delivered' => $dayDelivered,
                'in_progress' => $dayProgress,
                'revenue' => $dayRevenue,
                'success_rate' => $dayRate,
            ];

            $current->addDay();
        }

        // Urutkan tanggal terbaru di atas untuk tabel
        $dailyRecap = array_reverse($dailyData);

        return view('admin.reports.index', compact(
            'range',
            'startDate',
            'endDate',
            'totalCount',
            'totalRevenue',
            'deliveredCount',
            'inProgressCount',
            'successRate',
            'dailyData',
            'dailyRecap'
        ));
    }

    /**
     * Ekspor Laporan Pengiriman ke CSV
     */
    public function exportReport(Request $request): StreamedResponse
    {
        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date)->startOfDay() : Carbon::today()->subDays(30);
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date)->endOfDay() : Carbon::today()->endOfDay();

        $fileName = 'laporan-pengiriman-kirimcepat-' . Carbon::now()->format('YmdHis') . '.csv';

        $query = Shipment::with(['courier', 'user'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($query) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM untuk Excel compatibility
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // Header Kolom
            fputcsv($handle, [
                'Nomor Resi',
                'Tanggal Dibuat',
                'Pengirim',
                'Telepon Pengirim',
                'Kota Asal',
                'Penerima',
                'Telepon Penerima',
                'Kota Tujuan',
                'Layanan',
                'Berat Aktual (kg)',
                'Berat Volumetrik (kg)',
                'Berat Tagihan (kg)',
                'Biaya Pengiriman (Rp)',
                'Status',
                'Kurir',
            ]);

            $query->chunk(200, function ($shipments) use ($handle) {
                foreach ($shipments as $s) {
                    fputcsv($handle, [
                        $s->tracking_number,
                        $s->created_at->format('Y-m-d H:i:s'),
                        $s->sender_name,
                        $s->sender_phone,
                        $s->sender_city,
                        $s->recipient_name,
                        $s->recipient_phone,
                        $s->recipient_city,
                        $s->service_type,
                        $s->actual_weight,
                        $s->volumetric_weight,
                        $s->chargeable_weight,
                        $s->shipping_cost,
                        $s->status,
                        $s->courier ? $s->courier->name : 'Belum Ditugaskan',
                    ]);
                }
            });

            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Halaman 12 PDF: Manajemen Kurir
     */
    public function couriers(Request $request)
    {
        $couriers = Courier::withCount('activeShipments')->latest()->get();

        $totalCouriers = $couriers->count();
        $availableCouriers = $couriers->where('status', 'Tersedia')->count();
        $onDeliveryCouriers = $couriers->where('status', 'Di jalan')->count();
        $inactiveCouriers = $couriers->where('status', 'Tidak aktif')->count();

        // Paket yang belum ditugaskan kurir
        $unassignedPackages = Shipment::whereNull('courier_id')
            ->whereNotIn('status', [Shipment::STATUS_DITERIMA])
            ->latest()
            ->get();

        return view('admin.couriers.index', compact(
            'couriers',
            'totalCouriers',
            'availableCouriers',
            'onDeliveryCouriers',
            'inactiveCouriers',
            'unassignedPackages'
        ));
    }

    /**
     * Tambah Data Kurir Baru
     */
    public function storeCourier(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'service_area' => 'required|string|max:100',
            'status' => 'required|in:Tersedia,Di jalan,Tidak aktif',
        ]);

        Courier::create($validated);

        return back()->with('success', "Kurir {$validated['name']} berhasil ditambahkan ke armada operasional.");
    }

    /**
     * Update Status Kurir
     */
    public function updateCourierStatus(Request $request, Courier $courier)
    {
        $request->validate([
            'status' => 'required|in:Tersedia,Di jalan,Tidak aktif',
        ]);

        $courier->update(['status' => $request->status]);

        return back()->with('success', "Status kurir {$courier->name} diperbarui menjadi {$request->status}.");
    }

    /**
     * Penugasan Paket ke Kurir dari Halaman Kurir
     */
    public function assignPackageToCourier(Request $request)
    {
        $request->validate([
            'shipment_id' => 'required|exists:shipments,id',
            'courier_id' => 'required|exists:couriers,id',
        ]);

        $shipment = Shipment::findOrFail($request->shipment_id);
        $courier = Courier::findOrFail($request->courier_id);

        if ($courier->status === 'Tidak aktif') {
            return back()->with('error', "Kurir {$courier->name} sedang tidak aktif dan tidak dapat menerima penugasan baru.");
        }

        DB::transaction(function () use ($shipment, $courier) {
            $shipment->update(['courier_id' => $courier->id]);

            ShipmentLog::create([
                'shipment_id' => $shipment->id,
                'status' => $shipment->status,
                'location' => $courier->service_area ?: 'Hub Utama',
                'description' => "Kurir ditugaskan dari panel armada: {$courier->name} ({$courier->phone}).",
                'updated_by' => auth()->id(),
            ]);
        });

        return back()->with('success', "Paket {$shipment->tracking_number} berhasil ditugaskan ke {$courier->name}.");
    }
}
