<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use App\Models\Shipment;
use App\Services\CurrencyService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    /**
     * Display the official shipment reports and export center.
     */
    public function index(Request $request, CurrencyService $currencyService)
    {
        $user = Auth::user();
        $query = Shipment::with(['origin', 'destination', 'carrier', 'customer']);

        // RBAC: Customer can only view their own reports
        if ($user && $user->isCustomer()) {
            $query->where('customer_id', $user->id);
        }

        // Filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('carrier_id')) {
            $query->where('carrier_id', $request->carrier_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('expected_departure', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('expected_departure', '<=', $request->date_to);
        }

        $shipments = (clone $query)->orderBy('id', 'desc')->get();

        $totalTonnageKg = (float) $shipments->sum('weight_kg');
        $deliveredCount = $shipments->where('status', 'DELIVERED')->count();
        $inTransitCount = $shipments->where('status', 'IN_TRANSIT')->count();
        $delayedCount = $shipments->where('is_delayed', true)->count();

        $stats = [
            'total_shipments' => $shipments->count(),
            'total_tonnage_kg' => $totalTonnageKg,
            'delivered_count' => $deliveredCount,
            'in_transit_count' => $inTransitCount,
            'delayed_count' => $delayedCount,
            'on_time_rate' => $shipments->count() > 0 
                ? round((($shipments->count() - $delayedCount) / $shipments->count()) * 100, 1) 
                : 100,
        ];

        $carriers = Carrier::where('is_active', true)->get();

        // Support direct CSV Export
        if ($request->query('export') === 'csv') {
            return $this->exportCsv($shipments);
        }

        return view('reports.index', compact('shipments', 'stats', 'carriers'));
    }

    /**
     * Stream CSV download of cargo shipment report.
     */
    protected function exportCsv($shipments): StreamedResponse
    {
        $filename = 'Laporan_Rekapitulasi_Kargo_AgriLian_' . now()->format('Ymd_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($shipments) {
            $file = fopen('php://output', 'w');
            
            // UTF-8 BOM for Excel compatibility
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($file, [
                'No.',
                'Nomor Resi (Waybill)',
                'Tanggal Keberangkatan',
                'Estimasi Tiba (ETA)',
                'Nama Komoditas / Muatan',
                'Bobot (kg)',
                'Mitra / Customer',
                'Armada Ekspedisi',
                'Moda Transportasi',
                'Lokasi Asal',
                'Lokasi Tujuan',
                'Status Kargo',
                'Keterlambatan (Delayed)',
            ]);

            foreach ($shipments as $idx => $s) {
                fputcsv($file, [
                    $idx + 1,
                    $s->tracking_number,
                    $s->expected_departure ? date('d/m/Y H:i', strtotime($s->expected_departure)) : '-',
                    $s->expected_arrival ? date('d/m/Y H:i', strtotime($s->expected_arrival)) : '-',
                    $s->cargo_type,
                    number_format($s->weight_kg, 2, '.', ''),
                    $s->customer->name ?? '-',
                    $s->carrier->name ?? '-',
                    $s->carrier->transport_mode ?? '-',
                    $s->origin->name ?? '-',
                    $s->destination->name ?? '-',
                    $s->status,
                    $s->is_delayed ? 'Ya' : 'Tidak',
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
