<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Parkir;
use App\Models\Slot;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            // Today's statistics
            $today = Carbon::today();
            $tomorrow = Carbon::tomorrow();

        // Total parkir hari ini
        $totalParkirHariIni = Parkir::whereBetween('waktu_mulai', [$today, $tomorrow])->count();

        // Revenue hari ini (paid only)
        $revenueHariIni = Parkir::whereBetween('waktu_mulai', [$today, $tomorrow])
            ->where('status', 'paid')
            ->sum('total_biaya');

        // Parkir yang belum bayar hari ini
        $belumBayarHariIni = Parkir::whereBetween('waktu_mulai', [$today, $tomorrow])
            ->where('status', 'unpaid')
            ->count();

        // Total outstanding (belum bayar)
        $totalOutstanding = Parkir::where('status', 'unpaid')->sum('total_biaya');

        // Kendaraan yang sedang aktif (belum selesai)
        $kendaraanAktif = Parkir::whereNull('waktu_selesai')->count();

        // Total slot
        $totalSlot = Slot::count();

        // Slot terisi (ada kendaraan aktif)
        $slotTerisi = Parkir::whereNull('waktu_selesai')->distinct('slot_id')->count('slot_id');

        // Slot kosong
        $slotKosong = $totalSlot - $slotTerisi;

        // Breakdown by jenis kendaraan hari ini
        $jeniKendaraanStats = Parkir::whereBetween('waktu_mulai', [$today, $tomorrow])
            ->whereNotNull('waktu_mulai')
            ->whereNotNull('jenis_kendaraan')
            ->get()
            ->groupBy('jenis_kendaraan')
            ->map(function ($group, $jenis) {
                return (object)[
                    'jenis_kendaraan' => $jenis,
                    'total' => $group->count(),
                    'revenue' => $group->sum('total_biaya')
                ];
            })
            ->values();

        // Statistik per jam hari ini - gunakan collection untuk SQLite compatibility
        $perJamRaw = Parkir::whereBetween('waktu_mulai', [$today, $tomorrow])
            ->whereNotNull('waktu_mulai')
            ->get()
            ->groupBy(function ($item) {
                return $item->waktu_mulai ? $item->waktu_mulai->format('H') : '00';
            })
            ->map(function ($group) {
                return [
                    'jam' => (int)$group[0]->waktu_mulai->format('H'),
                    'total' => $group->count(),
                    'revenue' => $group->sum('total_biaya')
                ];
            })
            ->sortBy('jam')
            ->values();

        $perJamStats = $perJamRaw;

        // Rata-rata durasi parkir hari ini - gunakan collection untuk SQLite compatibility
        $withDuration = Parkir::whereBetween('waktu_mulai', [$today, $tomorrow])
            ->whereNotNull('waktu_selesai')
            ->get()
            ->map(function ($item) {
                return $item->waktu_selesai->diffInMinutes($item->waktu_mulai);
            });

        $avgDurasi = $withDuration->count() > 0 ? $withDuration->average() : 0;

        // Top 10 parkir terbaru
        $parkirTerbaru = Parkir::latest('waktu_mulai')->take(10)->get();

        // Total users (admin)
        $totalAdmin = User::where('is_admin', 1)->count();

        // Total users (regular)
        $totalUser = User::where('is_admin', 0)->count();

        // Total all users
        $totalAllUsers = User::count();

        // Recent users
        $recentUsers = User::latest('created_at')->take(5)->get();

        // 7 hari terakhir revenue - gunakan collection untuk compatibility
        $revenueChartRaw = Parkir::where('status', 'paid')
            ->whereBetween('waktu_mulai', [Carbon::now()->subDays(7), $tomorrow])
            ->whereNotNull('waktu_mulai')
            ->get()
            ->groupBy(function ($item) {
                return $item->waktu_mulai ? $item->waktu_mulai->format('Y-m-d') : now()->format('Y-m-d');
            })
            ->map(function ($group, $tanggal) {
                return [
                    'tanggal' => $tanggal,
                    'total' => $group->count(),
                    'revenue' => $group->sum('total_biaya')
                ];
            })
            ->sortBy('tanggal')
            ->values();

        $revenueChart = $revenueChartRaw;

            return view('admin.dashboard.index', [
                'totalParkirHariIni' => $totalParkirHariIni,
                'revenueHariIni' => $revenueHariIni,
                'belumBayarHariIni' => $belumBayarHariIni,
                'totalOutstanding' => $totalOutstanding,
                'kendaraanAktif' => $kendaraanAktif,
                'totalSlot' => $totalSlot,
                'slotTerisi' => $slotTerisi,
                'slotKosong' => $slotKosong,
                'jeniKendaraanStats' => $jeniKendaraanStats,
                'perJamStats' => $perJamStats,
                'avgDurasi' => $avgDurasi ?? 0,
                'parkirTerbaru' => $parkirTerbaru,
                'totalAdmin' => $totalAdmin,
                'totalUser' => $totalUser,
                'totalAllUsers' => $totalAllUsers,
                'recentUsers' => $recentUsers,
                'revenueChart' => $revenueChart,
            ]);
        } catch (\Exception $e) {
            // Fallback dengan data kosong jika ada error
            return view('admin.dashboard.index', [
                'totalParkirHariIni' => 0,
                'revenueHariIni' => 0,
                'belumBayarHariIni' => 0,
                'totalOutstanding' => 0,
                'kendaraanAktif' => 0,
                'totalSlot' => 0,
                'slotTerisi' => 0,
                'slotKosong' => 0,
                'jeniKendaraanStats' => collect(),
                'perJamStats' => collect(),
                'avgDurasi' => 0,
                'parkirTerbaru' => collect(),
                'totalAdmin' => 0,
                'totalUser' => 0,
                'totalAllUsers' => 0,
                'recentUsers' => collect(),
                'revenueChart' => collect(),
            ]);
        }
    }
}
