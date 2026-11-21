<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrackingController extends Controller
{
    /**
     * Halaman Pelacakan Paket (Halaman 8 PDF)
     */
    public function index(Request $request): View
    {
        $trackingNumber = trim((string) $request->input('resi', $request->input('tracking_number')));
        $shipment = null;
        $searched = false;

        if (! empty($trackingNumber)) {
            $searched = true;
            $shipment = Shipment::with(['user', 'courier', 'logs.updater'])
                ->where('tracking_number', $trackingNumber)
                ->first();
        }

        return view('tracking.index', compact('shipment', 'trackingNumber', 'searched'));
    }
}
