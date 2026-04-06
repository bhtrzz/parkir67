<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Parkir;
use Carbon\Carbon;

class ExportController extends Controller
{
    /**
     * Export Parkir data to CSV
     */
    public function exportCSV(Request $request)
    {
        $query = Parkir::query();

        // Filter by date range jika ada
        if ($request->filled('start_date')) {
            $query->whereDate('waktu_mulai', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('waktu_mulai', '<=', $request->end_date);
        }

        // Filter by status jika ada
        if ($request->filled('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        $parkirs = $query->orderBy('waktu_mulai', 'desc')->get();

        // Prepare CSV content
        $csv = "Plat Nomor, Jenis Kendaraan, Tarif, Waktu Mulai, Waktu Selesai, Total Biaya, Status, Slot ID\n";
        
        foreach ($parkirs as $parkir) {
            $csv .= $this->escapeCSV($parkir->plat_nomor) . ",";
            $csv .= $this->escapeCSV($parkir->jenis_kendaraan) . ",";
            $csv .= $this->escapeCSV($parkir->tarif) . ",";
            $csv .= $this->escapeCSV($parkir->waktu_mulai->format('d-m-Y H:i:s')) . ",";
            $csv .= $this->escapeCSV($parkir->waktu_selesai ? $parkir->waktu_selesai->format('d-m-Y H:i:s') : '-') . ",";
            $csv .= $this->escapeCSV($parkir->total_biaya) . ",";
            $csv .= $this->escapeCSV($parkir->status) . ",";
            $csv .= $this->escapeCSV($parkir->slot_id ?? '-') . "\n";
        }

        $filename = 'laporan-parkir-' . now()->format('d-m-Y-H-i-s') . '.csv';

        return response()
            ->streamDownload(
                function () use ($csv) {
                    echo $csv;
                },
                $filename,
                [
                    'Content-Type' => 'text/csv',
                    'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                ]
            );
    }

    /**
     * Show print preview untuk PDF
     */
    public function showPrintPreview(Request $request)
    {
        $query = Parkir::query();

        // Filter by date range
        if ($request->filled('start_date')) {
            $query->whereDate('waktu_mulai', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('waktu_mulai', '<=', $request->end_date);
        }

        // Filter by status
        if ($request->filled('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        $parkirs = $query->orderBy('waktu_mulai', 'desc')->get();

        // Hitung statistik
        $totalParkir = $parkirs->count();
        $totalRevenue = $parkirs->where('status', 'paid')->sum('total_biaya');
        $belumBayar = $parkirs->where('status', 'unpaid')->count();
        $totalOutstanding = $parkirs->where('status', 'unpaid')->sum('total_biaya');

        return view('admin.reports.print-preview', [
            'parkirs' => $parkirs,
            'totalParkir' => $totalParkir,
            'totalRevenue' => $totalRevenue,
            'belumBayar' => $belumBayar,
            'totalOutstanding' => $totalOutstanding,
            'startDate' => $request->start_date,
            'endDate' => $request->end_date,
        ]);
    }

    /**
     * Escape CSV value
     */
    private function escapeCSV($value)
    {
        if (strpos($value, ',') !== false || strpos($value, '"') !== false || strpos($value, "\n") !== false) {
            return '"' . str_replace('"', '""', $value) . '"';
        }
        return $value;
    }
}
