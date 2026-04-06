<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Parkir;
use Illuminate\Support\Facades\Log;
use App\Models\AuditLog;
use App\Models\Slot;

class ParkirController extends Controller
{
    /**
     * Admin list view of parkir records.
     */
    public function index(Request $request)
    {
        $query = Parkir::query();

        // filter by status (parkir / selesai)
        if ($request->filled('status') && in_array($request->status, ['parkir', 'selesai'])) {
            $query->where('status', $request->status);
        }

        // filter by waktu_mulai date range
        if ($request->filled('date_from')) {
            $query->whereDate('waktu_mulai', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('waktu_mulai', '<=', $request->date_to);
        }

        // server-side sorting
        $allowed = ['id','plat_nomor','jenis_kendaraan','waktu_mulai','waktu_selesai','total_biaya','status','created_at'];
        $sortBy = $request->get('sort_by', 'created_at');
        $sortDir = $request->get('sort_dir', 'desc');

        if (!in_array($sortBy, $allowed)) {
            $sortBy = 'created_at';
        }
        if (!in_array(strtolower($sortDir), ['asc','desc'])) {
            $sortDir = 'desc';
        }

        $parkirs = $query->orderBy($sortBy, $sortDir)->paginate(15)->withQueryString();

        return view('admin.parkirs.index', compact('parkirs'));
    }

    /**
     * Show single parkir record (admin)
     */
    public function show($id)
    {
        $parkir = Parkir::findOrFail($id);

        return view('admin.parkirs.show', compact('parkir'));
    }

    /**
     * Mark record as paid/selesai (compute total if needed)
     */
    public function markPaid($id)
    {
        $parkir = Parkir::findOrFail($id);

        if ($parkir->status !== 'selesai') {
            // compute total if not set
            try {
                $durasiJam = (int) ceil(now()->diffInSeconds($parkir->waktu_mulai) / 3600);
            } catch (\Exception $e) {
                Log::error('Gagal menghitung durasi markPaid: '.$e->getMessage());
                $durasiJam = 1;
            }

            $durasiJam = max(1, $durasiJam);
            $total = $durasiJam * $parkir->tarif;

            $parkir->update([
                'waktu_selesai' => now(),
                'total_biaya' => $total,
                'status' => 'selesai'
            ]);
            // write audit log
            AuditLog::create([
                'action' => 'mark_paid',
                'parkir_id' => $parkir->id,
                'user' => null,
                'meta' => [
                    'total_biaya' => $total,
                    'durasi_jam' => $durasiJam,
                ],
            ]);
        }

        return redirect()->route('admin.parkirs.show', $parkir->id)->with('success', 'Parkir ditandai selesai.');
    }

    /**
     * Delete a parkir record
     */
    public function destroy($id)
    {
        $parkir = Parkir::findOrFail($id);
        $parkir->delete();

        AuditLog::create([
            'action' => 'deleted',
            'parkir_id' => $parkir->id,
            'user' => null,
            'meta' => [
                'plat_nomor' => $parkir->plat_nomor,
                'jenis_kendaraan' => $parkir->jenis_kendaraan,
                'total_biaya' => $parkir->total_biaya,
            ],
        ]);

        return redirect()->route('admin.parkirs')->with('success', 'Record parkir dihapus.');
    }

    public function mulai(Request $request)
    {
        $data = $request->validate([
            'jenis_kendaraan' => 'required|in:motor,mobil',
            'plat_nomor' => 'required|string|max:50',
        ]);

        $tarif = $data['jenis_kendaraan'] === 'motor' ? 2000 : 5000;

        $parkir = Parkir::create([
            'jenis_kendaraan' => $data['jenis_kendaraan'],
            'plat_nomor' => $data['plat_nomor'],
            'tarif' => $tarif,
            'waktu_mulai' => now(),
            'status' => 'parkir'
        ]);

        // Assign first available slot matching type (if any)
        $slotQuery = Slot::where('status','available');
        if ($data['jenis_kendaraan'] === 'motor') {
            $slotQuery->where(function($q){ $q->where('type','motor')->orWhereNull('type'); });
        } else {
            $slotQuery->where(function($q){ $q->where('type','mobil')->orWhereNull('type'); });
        }

        $slot = $slotQuery->orderBy('slot_number')->first();
        if ($slot) {
            $slot->update(['status' => 'occupied']);
            $parkir->slot_id = $slot->id;
            $parkir->save();

            // audit
            AuditLog::create([
                'action' => 'slot_assigned',
                'parkir_id' => $parkir->id,
                'user' => null,
                'meta' => ['slot_id' => $slot->id, 'slot_number' => $slot->slot_number],
            ]);
        }
        session([
            'parkir_id' => $parkir->id,
        ]);

        return redirect()->route('parkir')->with('success', 'Parkir dimulai');
    }

    public function selesai()
    {
        $parkirId = session('parkir_id');

        if (!$parkirId) {
            return redirect()->route('parkir')->with('error', 'Tidak ada sesi parkir aktif.');
        }

        $parkir = Parkir::find($parkirId);
        if (!$parkir) {
            // session mungkin masih ada tapi record di DB terhapus
            session()->forget('parkir_id');
            return redirect()->route('parkir')->with('error', 'Data parkir tidak ditemukan.');
        }

        // Pastikan waktu_mulai adalah Carbon (model casting handles ini)
        try {
            $durasiJam = (int) ceil(now()->diffInSeconds($parkir->waktu_mulai) / 3600);
    } catch (\Exception $e) {
            Log::error('Gagal menghitung durasi parkir: '.$e->getMessage());
            $durasiJam = 1;
        }

        // Batas bawah: minimal 1 jam penagihan
        $durasiJam = max(1, $durasiJam);

        $total = max(0, $durasiJam * $parkir->tarif);

        $parkir->update([
            'waktu_selesai' => now(),
            'total_biaya' => $total,
            'status' => 'selesai'
        ]);

        // free slot if assigned
        if ($parkir->slot_id) {
            $s = Slot::find($parkir->slot_id);
            if ($s) {
                $s->update(['status' => 'available']);
                AuditLog::create([
                    'action' => 'slot_freed',
                    'parkir_id' => $parkir->id,
                    'user' => null,
                    'meta' => ['slot_id' => $s->id, 'slot_number' => $s->slot_number],
                ]);
            }
        }
        session()->forget('parkir_id');

        // Store last finished parkir id so public page can show a receipt button
        session(['last_parkir_id' => $parkir->id]);

        // Redirect parker back to the public parkir page with total flashed
        return redirect()->route('parkir')->with('done', $total);
    }

    /**
     * Show printable receipt for a parkir record.
     */
    public function receipt($id)
    {
        $parkir = Parkir::findOrFail($id);

        return view('parkir.receipt', compact('parkir'));
    }

    /**
     * Return a PDF download of the receipt if dompdf is installed,
     * otherwise fallback to the HTML receipt view.
     */
    public function receiptPdf($id)
    {
        $parkir = Parkir::findOrFail($id);

        // Prefer Barryvdh facade if available
        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            try {
                $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('parkir.receipt', compact('parkir'));
                // small paper size suitable for receipts
                $pdf->setPaper([0, 0, 283, 595], 'portrait');
                return $pdf->download('struk-parkir-' . $parkir->id . '.pdf');
            } catch (\Exception $e) {
                // fallback to HTML view if PDF generation fails
                return view('parkir.receipt', compact('parkir'))->with('pdf_error', $e->getMessage());
            }
        }

        // If dompdf not available, return the HTML receipt with notice
        return view('parkir.receipt', compact('parkir'))->with('pdf_unavailable', true);
    }
}
