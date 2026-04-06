<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Parkir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Poppins', 'Inter', sans-serif;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
        }
        @media print {
            body {
                background: white;
            }
            .no-print {
                display: none;
            }
            .page-break {
                page-break-after: always;
            }
        }
        
        body {
            background-color: #f5f7fa;
            padding: 20px;
        }

        .report-header {
            background: white;
            padding: 30px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .report-header h1 {
            color: #0d6efd;
            margin-bottom: 10px;
            text-align: center;
        }

        .report-header .info {
            text-align: center;
            color: #6c757d;
            font-size: 14px;
        }

        .stats-box {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .stat-item {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
        }

        .stat-item.revenue {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .stat-item.unpaid {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        }

        .stat-item.outstanding {
            background: linear-gradient(135deg, #30cfd0 0%, #330867 100%);
        }

        .stat-item .value {
            font-size: 24px;
            font-weight: bold;
            margin: 10px 0;
        }

        .stat-item .label {
            font-size: 12px;
            opacity: 0.9;
        }

        .table-box {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background-color: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
        }

        .table tbody td {
            padding: 12px;
            border-bottom: 1px solid #dee2e6;
            vertical-align: middle;
        }

        .badge {
            padding: 0.4rem 0.8rem;
            font-size: 11px;
            font-weight: 500;
        }

        .button-group {
            margin-bottom: 20px;
            text-align: right;
        }

        .btn {
            margin-left: 10px;
        }

        .print-button {
            background: #0d6efd;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }

        .print-button:hover {
            background: #0b5ed7;
        }

        @media print {
            .button-group {
                display: none;
            }
            
            body {
                padding: 0;
            }
        }
    </style>
</head>
<body>
    <div class="button-group no-print">
        <button onclick="window.print()" class="print-button">
            <i class="fa fa-print"></i> Print / Simpan Sebagai PDF
        </button>
        <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="report-header">
        <h1>📋 Laporan Parkir</h1>
        <div class="info">
            <p style="font-size: 18px; font-weight: 600; margin-bottom: 5px;">67 Parkir</p>
            <p>Laporan Data Parkir</p>
            @if($startDate || $endDate)
                <p>Periode: 
                    {{ $startDate ? \Carbon\Carbon::parse($startDate)->format('d F Y') : 'Awal' }} 
                    hingga 
                    {{ $endDate ? \Carbon\Carbon::parse($endDate)->format('d F Y') : 'Akhir' }}
                </p>
            @else
                <p>Periode: Semua Data</p>
            @endif
            <p style="font-size: 12px; margin-top: 10px;">Dicetak pada: {{ now()->format('d F Y H:i:s') }}</p>
        </div>
    </div>

    <!-- Statistics -->
    <div class="stats-box">
        <div class="stats-row">
            <div class="stat-item">
                <div class="label">Total Parkir</div>
                <div class="value">{{ $totalParkir }}</div>
            </div>
            <div class="stat-item revenue">
                <div class="label">Total Revenue</div>
                <div class="value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
            </div>
            <div class="stat-item unpaid">
                <div class="label">Belum Bayar</div>
                <div class="value">{{ $belumBayar }}</div>
            </div>
            <div class="stat-item outstanding">
                <div class="label">Total Piutang</div>
                <div class="value">Rp {{ number_format($totalOutstanding, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="table-box">
        <h5 class="mb-3">Detail Parkir</h5>
        
        @if($parkirs->count() > 0)
            <div style="overflow-x: auto;">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th style="width: 10%;">No</th>
                            <th>Plat Nomor</th>
                            <th>Jenis</th>
                            <th>Waktu Mulai</th>
                            <th>Waktu Selesai</th>
                            <th style="width: 12%;">Total Biaya</th>
                            <th>Status</th>
                            <th>Slot</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($parkirs as $key => $parkir)
                            <tr>
                                <td>{{ $key + 1 }}</td>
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
                                <td><strong>Rp {{ number_format($parkir->total_biaya, 0, ',', '.') }}</strong></td>
                                <td>
                                    @if($parkir->status == 'paid')
                                        <span class="badge bg-success">Lunas</span>
                                    @else
                                        <span class="badge bg-warning">Belum Bayar</span>
                                    @endif
                                </td>
                                <td>{{ $parkir->slot_id ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    Tidak ada data
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Footer -->
            <div style="margin-top: 40px; padding-top: 20px; border-top: 1px solid #dee2e6;">
                <div style="float: right; text-align: center; width: 200px; margin-top: 60px;">
                    <p>Mengetahui,</p>
                    <p style="height: 60px;"></p>
                    <p>________________________</p>
                </div>
                <div style="clear: both;"></div>
            </div>
        @else
            <div class="alert alert-info">
                Tidak ada data parkir untuk periode yang dipilih.
            </div>
        @endif
    </div>

    <script>
        // Prevent accidental close
        window.onbeforeunload = function() {
            // Commented out to allow normal navigation
            // return true;
        };
    </script>
    <script>
        // Auto-print when the preview loads
        window.addEventListener('load', function() {
            setTimeout(function() {
                try { window.print(); } catch(e) { /* ignore */ }
            }, 250);
        });
    </script>
</body>
</html>
