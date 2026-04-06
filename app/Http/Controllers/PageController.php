<?php

namespace App\Http\Controllers;
use App\Models\Parkir;
use App\Models\Slot;

class PageController extends Controller
{
    public function welcome()
    {
        return view('welcome-page');
    }

    public function home()
    {
        // total capacity at 67 Parkir (fixed): 80 mobil, 100 motor
        $totalSlots = [
            'mobil' => 80,
            'motor' => 100,
        ];

        // count currently active parkir (status == 'parkir') overall
        $occupiedCount = Parkir::where('status', 'parkir')->count();

        // also breakdown by jenis_kendaraan
        $occupiedByType = Parkir::where('status', 'parkir')
            ->select('jenis_kendaraan', \DB::raw('count(*) as count'))
            ->groupBy('jenis_kendaraan')
            ->pluck('count','jenis_kendaraan')
            ->toArray();

        // calculate available slots overall
        $availableCount = array_sum($totalSlots) - $occupiedCount;

        // and by type (default 0 if none)
        $availableByType = [
            'mobil' => ($totalSlots['mobil'] ?? 0) - ($occupiedByType['mobil'] ?? 0),
            'motor' => ($totalSlots['motor'] ?? 0) - ($occupiedByType['motor'] ?? 0),
        ];

        // total parkir records created today (per hari)
        $todayCount = Parkir::whereDate('created_at', now())->count();

        // breakdown of today's records by type
        $todayByType = Parkir::whereDate('created_at', now())
            ->select('jenis_kendaraan', \DB::raw('count(*) as count'))
            ->groupBy('jenis_kendaraan')
            ->pluck('count','jenis_kendaraan')
            ->toArray();

        return view('home', compact(
            'occupiedCount', 'availableCount', 'totalSlots', 'todayCount',
            'occupiedByType', 'availableByType', 'todayByType'
        ));
    }

    public function fitur()
    {
        return view('fitur');
    }

    public function lokasi()
    {
        return view('lokasi');
    }

    public function kontak()
    {
        return view('kontak');
    }
    public function parkir()
    {
        $parkir = null;
        if (session('parkir_id')) {
            $parkir = Parkir::with('slot')->find(session('parkir_id'));
        }

        return view('parkir', compact('parkir'));
    }

    public function dashboard()
    {
        // Get all slots from database
        $slots = Slot::all();
        
        // Calculate stats from actual slots
        $totalSlotCount = $slots->count();
        $occupiedSlotCount = $slots->where('status', 'occupied')->count();
        $availableSlotCount = $slots->where('status', 'available')->count();
        $disabledSlotCount = $slots->where('status', 'disabled')->count();

        // Get breakdown by type
        $totalByType = $slots->groupBy('type')->map->count();
        $occupiedByType = $slots->where('status', 'occupied')->groupBy('type')->map->count();
        $availableByType = $slots->where('status', 'available')->groupBy('type')->map->count();

        // Get active Parkir data
        $activeParkir = Parkir::where('status', 'parkir')->with('slot')->get();

        // Today's stats
        $todayCount = Parkir::whereDate('created_at', now())->count();

        return view('dashboard', compact(
            'slots', 'totalSlotCount', 'occupiedSlotCount', 'availableSlotCount', 'disabledSlotCount',
            'totalByType', 'occupiedByType', 'availableByType', 'activeParkir', 'todayCount'
        ));
    }

}
