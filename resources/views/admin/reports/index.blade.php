@extends('admin.layouts.app')

@section('title', 'Export Laporan - Admin Panel')

@section('content')
<div class="container-fluid p-4">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-1"><i class="fas fa-download"></i> Export Laporan</h1>
            <p class="text-muted">Download data parkir dalam format Excel atau PDF</p>
        </div>
    </div>

    <div class="row">
        <!-- Filter Form -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">Filter Data</h5>
                </div>
                <div class="card-body">
                    <form id="filterForm">
                        <div class="mb-3">
                            <label class="form-label">Tanggal Mulai</label>
                            <input type="date" class="form-control" id="startDate" name="start_date">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanggal Akhir</label>
                            <input type="date" class="form-control" id="endDate" name="end_date">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="all">Semua Status</option>
                                <option value="paid">Lunas</option>
                                <option value="unpaid">Belum Bayar</option>
                            </select>
                        </div>

                        <hr>

                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-primary" onclick="downloadCSV()">
                                <i class="fas fa-file-csv me-2"></i> Download CSV
                            </button>
                            <button type="button" class="btn btn-success" onclick="printPDF()">
                                <i class="fas fa-file-pdf me-2"></i> Lihat PDF
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Preview & Info -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">Format Export</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="p-3 bg-light rounded border">
                                <h6 class="mb-2">
                                    <i class="fas fa-file-csv text-success"></i> Format CSV
                                </h6>
                                <small class="text-muted d-block mb-2">
                                    ✓ Kompatibel dengan Excel dan Google Sheets
                                </small>
                                <small class="text-muted d-block mb-2">
                                    ✓ Mudah diedit dan dianalisis lebih lanjut
                                </small>
                                <small class="text-muted d-block">
                                    ✓ File ukuran kecil dan cepat diunduh
                                </small>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="p-3 bg-light rounded border">
                                <h6 class="mb-2">
                                    <i class="fas fa-file-pdf text-danger"></i> Format PDF
                                </h6>
                                <small class="text-muted d-block mb-2">
                                    ✓ Tampilan siap cetak profesional
                                </small>
                                <small class="text-muted d-block mb-2">
                                    ✓ Includes statistik dan ringkasan
                                </small>
                                <small class="text-muted d-block">
                                    ✓ Format tetap sama di semua perangkat
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sample Data -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">Data Parkir Terbaru</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0 table-sm">
                        <thead>
                            <tr class="border-bottom">
                                <th>Plat Nomor</th>
                                <th>Jenis</th>
                                <th>Waktu Mulai</th>
                                <th>Total Biaya</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse(\App\Models\Parkir::latest('waktu_mulai')->take(5)->get() as $parkir)
                                <tr>
                                    <td><strong>{{ $parkir->plat_nomor }}</strong></td>
                                    <td>{{ $parkir->jenis_kendaraan }}</td>
                                    <td>{{ $parkir->waktu_mulai->format('d-m-Y H:i') }}</td>
                                    <td>Rp {{ number_format($parkir->total_biaya, 0, ',', '.') }}</td>
                                    <td>
                                        @if($parkir->status == 'paid')
                                            <span class="badge bg-success">Lunas</span>
                                        @else
                                            <span class="badge bg-warning">Belum Bayar</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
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

<script>
    function downloadCSV() {
        const startDate = document.getElementById('startDate').value;
        const endDate = document.getElementById('endDate').value;
        const status = document.getElementById('status').value;

        let url = "{{ route('admin.export.csv') }}";
        const params = new URLSearchParams();
        
        if (startDate) params.append('start_date', startDate);
        if (endDate) params.append('end_date', endDate);
        if (status) params.append('status', status);

        if (params.toString()) {
            url += '?' + params.toString();
        }

        window.location.href = url;
    }

    function printPDF() {
        const startDate = document.getElementById('startDate').value;
        const endDate = document.getElementById('endDate').value;
        const status = document.getElementById('status').value;

        let url = "{{ route('admin.reports.preview') }}";
        const params = new URLSearchParams();
        
        if (startDate) params.append('start_date', startDate);
        if (endDate) params.append('end_date', endDate);
        if (status) params.append('status', status);

        if (params.toString()) {
            url += '?' + params.toString();
        }

        window.open(url, '_blank');
    }
</script>
@endsection
