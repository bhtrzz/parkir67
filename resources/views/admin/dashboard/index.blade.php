@extends('admin.layouts.app')

@section('title', 'Dashboard - Admin Panel')

@section('extra-css')
    <style>
        .stat-card {
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
        }
    </style>
@endsection

@section('content')
<div class="container-fluid p-4">
    <!-- Page Title -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-1">Dashboard</h1>
            <p class="text-muted">Statistik Parkir {{ now()->format('d F Y') }}</p>
        </div>
    </div>

    <!-- Key Metrics -->
    <div class="row mb-4">
        <!-- Total Parkir Hari Ini -->
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card stat-card bg-light border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small mb-1">Total Parkir Hari Ini</p>
                            <h4 class="mb-0">{{ $totalParkirHariIni }}</h4>
                        </div>
                        <div class="text-primary" style="font-size: 24px;">
                            <i class="fas fa-car"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Revenue Hari Ini -->
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card stat-card bg-light border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small mb-1">Revenue Hari Ini</p>
                            <h4 class="mb-0">Rp {{ number_format($revenueHariIni, 0, ',', '.') }}</h4>
                        </div>
                        <div class="text-success" style="font-size: 24px;">
                            <i class="fas fa-money-bill"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Belum Bayar -->
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card stat-card bg-light border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small mb-1">Belum Bayar Hari Ini</p>
                            <h4 class="mb-0">{{ $belumBayarHariIni }}</h4>
                        </div>
                        <div class="text-warning" style="font-size: 24px;">
                            <i class="fas fa-exclamation-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kendaraan Aktif -->
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card stat-card bg-light border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small mb-1">Kendaraan Aktif</p>
                            <h4 class="mb-0">{{ $kendaraanAktif }}</h4>
                        </div>
                        <div class="text-info" style="font-size: 24px;">
                            <i class="fas fa-hourglass-start"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Slot Information -->
    <div class="row mb-4">
        <div class="col-md-6 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">Status Slot</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col">
                            <div class="text-primary" style="font-size: 28px;">{{ $totalSlot }}</div>
                            <p class="text-muted small mb-0">Total Slot</p>
                        </div>
                        <div class="col border-start">
                            <div class="text-danger" style="font-size: 28px;">{{ $slotTerisi }}</div>
                            <p class="text-muted small mb-0">Terisi</p>
                        </div>
                        <div class="col border-start">
                            <div class="text-success" style="font-size: 28px;">{{ $slotKosong }}</div>
                            <p class="text-muted small mb-0">Kosong</p>
                        </div>
                    </div>
                    <div class="mt-3">
                        <div class="progress" style="height: 25px;">
                            <div class="progress-bar bg-danger" role="progressbar" 
                                 style="width: {{ $totalSlot > 0 ? ($slotTerisi / $totalSlot * 100) : 0 }}%">
                                {{ $totalSlot > 0 ? round($slotTerisi / $totalSlot * 100, 1) : 0 }}%
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Outstanding Amount -->
        <div class="col-md-6 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">Piutang</h5>
                </div>
                <div class="card-body">
                    <div class="text-center">
                        <div class="text-danger" style="font-size: 28px;">Rp {{ number_format($totalOutstanding, 0, ',', '.') }}</div>
                        <p class="text-muted small mb-2">Total Belum Bayar</p>
                        <a href="{{ route('admin.parkirs') }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-eye"></i> Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts and Details -->
    <div class="row mb-4">
        <!-- Revenue Chart -->
        <div class="col-lg-8 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">Revenue 7 Hari Terakhir</h5>
                </div>
                <div class="card-body">
                    <div style="position: relative; height: 300px;">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Box -->
        <div class="col-lg-4 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">Statistik Lainnya</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Rata-rata Durasi:</span>
                            <strong>{{ round($avgDurasi) }} menit</strong>
                        </div>
                    </div>
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Admin Aktif:</span>
                            <strong>{{ $totalAdmin }}</strong>
                        </div>
                    </div>
                    <div>
                        <span class="text-muted d-block mb-2">Jenis Kendaraan Hari Ini:</span>
                        <div class="small">
                            @forelse($jeniKendaraanStats as $stat)
                                <div class="d-flex justify-content-between mb-2">
                                    <span>{{ $stat->jenis_kendaraan ?? 'N/A' }}</span>
                                    <span class="badge bg-primary">{{ $stat->total }}</span>
                                </div>
                            @empty
                                <p class="text-muted">Belum ada data</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- User Statistics -->
    <div class="row mb-4">
        <div class="col-md-6 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">👥 Statistik User</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col">
                            <div class="text-primary" style="font-size: 28px;">{{ $totalAllUsers }}</div>
                            <p class="text-muted small mb-0">Total User</p>
                        </div>
                        <div class="col border-start">
                            <div class="text-info" style="font-size: 28px;">{{ $totalAdmin }}</div>
                            <p class="text-muted small mb-0">Admin</p>
                        </div>
                        <div class="col border-start">
                            <div class="text-success" style="font-size: 28px;">{{ $totalUser }}</div>
                            <p class="text-muted small mb-0">User Biasa</p>
                        </div>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-primary w-100">
                            <i class="fas fa-eye"></i> Kelola User
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Users -->
        <div class="col-md-6 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">User Terbaru</h5>
                </div>
                <div class="card-body" style="max-height: 280px; overflow-y: auto;">
                    @forelse($recentUsers as $user)
                        <div class="mb-3 pb-2 border-bottom">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="mb-1 font-weight-bold">{{ $user->name }}</p>
                                    <small class="text-muted">{{ $user->email }}</small>
                                </div>
                                <span class="badge @if($user->is_admin) bg-info @else bg-secondary @endif">
                                    {{ $user->is_admin ? 'Admin' : 'User' }}
                                </span>
                            </div>
                            <small class="text-muted">Bergabung {{ $user->created_at->diffForHumans() }}</small>
                        </div>
                    @empty
                        <p class="text-muted text-center py-4">Belum ada user</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Per Jam Statistics -->
    <div class="row mb-4">
        <div class="col-lg-12 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">Statistik Per Jam</h5>
                </div>
                <div class="card-body">
                    @if($perJamStats->count() > 0)
                        <div style="position: relative; height: 300px;">
                            <canvas id="perJamChart"></canvas>
                        </div>
                    @else
                        <p class="text-muted text-center py-4">Belum ada data untuk hari ini</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Parkir -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">Parkir Terbaru</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr class="border-bottom">
                                <th>Plat Nomor</th>
                                <th>Jenis</th>
                                <th>Mulai</th>
                                <th>Selesai</th>
                                <th>Total Biaya</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($parkirTerbaru as $parkir)
                                <tr>
                                    <td><strong>{{ $parkir->plat_nomor }}</strong></td>
                                    <td>{{ $parkir->jenis_kendaraan }}</td>
                                    <td>{{ $parkir->waktu_mulai->format('d-m-Y H:i') }}</td>
                                    <td>
                                        @if($parkir->waktu_selesai)
                                            {{ $parkir->waktu_selesai->format('d-m-Y H:i') }}
                                        @else
                                            <span class="badge bg-warning">Aktif</span>
                                        @endif
                                    </td>
                                    <td>Rp {{ number_format($parkir->total_biaya, 0, ',', '.') }}</td>
                                    <td>
                                        @if($parkir->status == 'paid')
                                            <span class="badge bg-success">Lunas</span>
                                        @else
                                            <span class="badge bg-warning">Belum Bayar</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.parkirs.show', $parkir->id) }}" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        Belum ada data parkir
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

@section('extra-js')
<script>
    // Revenue Chart (7 hari terakhir)
    const revenueCtx = document.getElementById('revenueChart');
    if (revenueCtx) {
        const revenueData = @json($revenueChart);
        
        new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: revenueData.map(item => new Date(item.tanggal).toLocaleDateString('id-ID', {month: 'short', day: 'numeric'})),
                datasets: [{
                    label: 'Revenue (Rp)',
                    data: revenueData.map(item => item.revenue),
                    borderColor: '#0d6efd',
                    backgroundColor: 'rgba(13, 110, 253, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointRadius: 4,
                    pointBackgroundColor: '#0d6efd'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });
    }

    // Per Jam Chart
    const perJamCtx = document.getElementById('perJamChart');
    if (perJamCtx) {
        const perJamData = @json($perJamStats);
        
        new Chart(perJamCtx, {
            type: 'bar',
            data: {
                labels: perJamData.map(item => item.jam + ':00'),
                datasets: [{
                    label: 'Jumlah Parkir',
                    data: perJamData.map(item => item.total),
                    backgroundColor: '#198754',
                    borderColor: '#146c43',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }
</script>
@endsection

@endsection
