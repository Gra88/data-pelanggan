<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pelanggan - Kantin Sehat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary-color: #013023;
            --primary-light: #015438;
            --secondary-color: #00c896;
            --success-color: #27ae60;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
            --text-color: #2d3748;
            --text-light: #718096;
            --border-color: #e2e8f0;
            --light-bg: #f8fff9;
        }
        
        body {
            background-color: #f7fafc;
            color: var(--text-color);
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            padding: 1rem;
        }
        
        .container-wrapper {
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .header-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
            border-radius: 12px;
            padding: 1.5rem;
            color: white;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 12px rgba(1, 48, 35, 0.15);
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            border-radius: 8px;
            padding: 0.5rem 1.25rem;
            font-weight: 500;
        }
        
        .btn-warning {
            background-color: #f39c12;
            border-color: #f39c12;
            color: white;
            border-radius: 8px;
            padding: 0.5rem 1.25rem;
            font-weight: 500;
        }
        
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            margin-bottom: 1.5rem;
            background-color: white;
        }
        
        .card-header {
            background-color: var(--primary-color);
            color: white;
            border-bottom: none;
            padding: 1rem 1.5rem;
            border-radius: 12px 12px 0 0;
        }
        
        /* Status Badge */
        .status-badge {
            padding: 0.4rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-block;
        }
        
        .status-aktif {
            background-color: rgba(39, 174, 96, 0.15);
            color: var(--success-color);
            border: 1px solid rgba(39, 174, 96, 0.2);
        }
        
        /* Stats Cards */
        .stat-card {
            text-align: center;
            padding: 1.25rem;
            border-radius: 10px;
            background-color: white;
            border: 1px solid var(--border-color);
            margin-bottom: 1rem;
            height: 100%;
        }
        
        .stat-icon {
            font-size: 2rem;
            margin-bottom: 0.75rem;
            color: var(--primary-color);
        }
        
        .stat-number {
            font-size: 1.8rem;
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 0.25rem;
        }
        
        /* Info Grid */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
        }
        
        .info-item {
            padding: 1rem;
            background-color: #f8fafc;
            border-radius: 8px;
            border-left: 4px solid var(--secondary-color);
        }
        
        .info-label {
            font-size: 0.85rem;
            color: var(--text-light);
            margin-bottom: 0.25rem;
        }
        
        /* Chart Container */
        .chart-container {
            position: relative;
            height: 300px;
            width: 100%;
        }
        
        /* Table Styles */
        .table-responsive {
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid var(--border-color);
        }
        
        .table {
            margin-bottom: 0;
        }
        
        .table thead th {
            background-color: #f8fafc;
            border-bottom: 2px solid var(--border-color);
            color: var(--text-color);
            font-weight: 600;
            padding: 1rem;
            white-space: nowrap;
        }
        
        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
            border-top: 1px solid var(--border-color);
        }
        
        .badge-takeaway {
            background-color: #e3f2fd;
            color: #1976d2;
        }
        
        .badge-diantar {
            background-color: #f3e5f5;
            color: #7b1fa2;
        }
        
        @media (max-width: 768px) {
            body {
                padding: 0.5rem;
            }
            
            .container-wrapper {
                padding: 0;
            }
            
            .header-section {
                padding: 1.25rem;
                border-radius: 0 0 12px 12px;
            }
            
            .header-section .btn-group {
                width: 100%;
                margin-top: 1rem;
            }
            
            .header-section .btn {
                width: 100%;
            }
            
            .customer-header {
                padding: 1.5rem 1rem;
                text-align: center;
            }
            
            .customer-name {
                font-size: 1.5rem;
            }
            
            .card-body {
                padding: 1.25rem;
            }
            
            .table-responsive {
                font-size: 0.9rem;
            }
            
            .table thead th,
            .table tbody td {
                padding: 0.75rem 0.5rem;
            }
            
            .chart-container {
                height: 250px;
            }
            
            .stat-card {
                padding: 1rem;
            }
            
            .stat-number {
                font-size: 1.5rem;
            }
            
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            .btn-group {
                flex-direction: column;
                width: 100%;
            }
            
            .btn-group .btn {
                width: 100%;
                margin-bottom: 0.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container-wrapper">
        <!-- Header Section -->
        <div class="header-section">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
                <div>
                    <h2>Detail Pelanggan</h2>
                    <p>Informasi lengkap dan statistik pelanggan</p>
                </div>
                <div class="d-flex flex-column flex-md-row gap-2 mt-2 mt-md-0">
                    <a href="index.html" class="btn btn-light">
                        <i class="bi bi-arrow-left me-1"></i>Kembali
                    </a>
                    <a href="edit.html" class="btn btn-warning">
                        <i class="bi bi-pencil me-1"></i>Edit
                    </a>
                    <a href="transaksi.html?nisn=1234567890" class="btn btn-primary">
                        <i class="bi bi-cash me-1"></i>Tambah Transaksi
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Customer Profile Header -->
        <div class="customer-header card p-3">
            <div class="row align-items-center">
                <div class="col-md-3">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; color: white; font-size: 2rem;">
                            <i class="bi bi-person"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="fs-4 fw-bold text-primary mb-1">Verstappen</div>
                    <div class="text-muted mb-2">NISN: 1234567890</div>
                    <span class="status-badge status-aktif">
                        <i class="bi bi-check-circle me-1"></i>Pelanggan Aktif
                    </span>
                </div>
                <div class="col-md-3">
                    <div class="text-muted">Terdaftar sejak</div>
                    <div class="fw-bold">15 Januari 2024</div>
                </div>
            </div>
        </div>
        
        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-cart-check"></i>
                    </div>
                    <div class="stat-number">47</div>
                    <div class="text-muted small">Total Transaksi</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-cash-coin"></i>
                    </div>
                    <div class="stat-number">Rp 450.000</div>
                    <div class="text-muted small">Total Pengeluaran</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div class="stat-number">3 Hari</div>
                    <div class="text-muted small">Sejak Transaksi Terakhir</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <div class="stat-number">32x</div>
                    <div class="text-muted small">Takeaway</div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-person-badge me-2"></i>
                            Informasi Pelanggan
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="info-grid">
                            <div class="info-item">
                                <div class="info-label">Nama Lengkap</div>
                                <div class="fw-bold">Ahmad Rizki</div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">Kelas</div>
                                <div class="fw-bold">12</div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">Jurusan</div>
                                <div class="fw-bold">IPA</div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">No. Telepon</div>
                                <div class="fw-bold">081234567890</div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">Email</div>
                                <div class="fw-bold">ahmad.rizki@sekolah.id</div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">Status</div>
                                <div>
                                    <span class="status-badge status-aktif">Aktif</span>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">Tanggal Pendaftaran</div>
                                <div class="fw-bold">15 Januari 2024</div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">Transaksi Terakhir</div>
                                <div class="fw-bold">10 Maret 2024</div>
                            </div>
                        </div>
                        
                        <!-- Customer Notes -->
                        <div class="mt-4">
                            <div class="p-3 rounded-3" style="background-color: #fffaf0; border: 1px solid #ffeaa7;">
                                <div class="fw-bold text-warning mb-2">
                                    <i class="bi bi-journal-text me-1"></i>
                                    Catatan Pelanggan
                                </div>
                                <div>
                                    <ul>
                                        <li>Alergi seafood dan kacang tanah</li>
                                        <li>Lebih suka makanan tidak pedas</li>
                                        <li>Sering pesan takeaway</li>
                                        <li>Biasanya beli di jam istirahat 2</li>
                                    </ul>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Chart Section -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-graph-up me-2"></i>
                            Aktivitas Bulanan (Januari - Desember 2026)
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="chart-container">
                            <canvas id="activityChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <!-- Menu Favorit -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-star me-2 text-warning"></i>
                            Menu Favorit
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span>Nasi Goreng Sehat</span>
                                <span class="fw-bold">15x</span>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar bg-warning" style="width: 75%"></div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span>Jus Jeruk</span>
                                <span class="fw-bold">12x</span>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar bg-info" style="width: 60%"></div>
                            </div>
                        </div>
                        <div class="mb-2">
                            <div class="d-flex justify-content-between mb-1">
                                <span>Paket Makan Siang</span>
                                <span class="fw-bold">6x</span>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar bg-primary" style="width: 30%"></div>
                            </div>
                        </div>
                        <div class="mt-3 text-center">
                            <small class="text-muted">Berdasarkan 47 transaksi terakhir</small>
                        </div>
                    </div>
                </div>
                
                <!-- Waktu Kunjungan -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-clock me-2"></i>
                            Waktu Kunjungan Favorit
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span>Jam Istirahat 2</span>
                                <span class="fw-bold">35x</span>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar" style="background-color: #013023; width: 85%"></div>
                            </div>
                        </div>
                        <div class="mb-2">
                            <div class="d-flex justify-content-between mb-1">
                                <span>Jam Istirahat 1</span>
                                <span class="fw-bold">12x</span>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar" style="background-color: #015438; width: 40%"></div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Tipe Pesanan -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-box me-2"></i>
                            Tipe Pesanan
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-6 mb-3">
                                <div class="fw-bold text-primary fs-4">32</div>
                                <div class="text-muted small">Takeaway</div>
                            </div>
                            <div class="col-6 mb-3">
                                <div class="fw-bold text-primary fs-4">15</div>
                                <div class="text-muted small">Diantar</div>
                            </div>
                            <div class="col-12">
                                <div class="text-muted small">
                                    <i class="bi bi-info-circle me-1"></i>
                                    68% pesanan diambil sendiri
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Transaksi Terakhir -->
        <div class="card">
            <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
                <h5 class="mb-2 mb-md-0">
                    <i class="bi bi-clock-history me-2"></i>
                    Riwayat Transaksi Terbaru
                </h5>
                <div class="d-flex gap-2">
                    <a href="riwayat.html" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-list-ul me-1"></i>Lihat Semua
                    </a>
                    <a href="transaksi.html?nisn=1234567890" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus me-1"></i>Tambah
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Waktu</th>
                                <th>Menu</th>
                                <th class="text-end">Jumlah</th>
                                <th class="text-end">Total</th>
                                <th>Tipe</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>10 Mar 2024</td>
                                <td>Istirahat 2</td>
                                <td>Nasi Goreng Sehat + Jus Jeruk</td>
                                <td class="text-end">2 item</td>
                                <td class="text-end">Rp 25.000</td>
                                <td>
                                    <span class="badge badge-takeaway">Takeaway</span>
                                </td>
                                <td>
                                    <span class="badge bg-success">Lunas</span>
                                </td>
                            </tr>
                            <tr>
                                <td>8 Mar 2024</td>
                                <td>Istirahat 1</td>
                                <td>Salad Buah + Air Mineral</td>
                                <td class="text-end">2 item</td>
                                <td class="text-end">Rp 18.000</td>
                                <td>
                                    <span class="badge badge-diantar">Diantar</span>
                                </td>
                                <td>
                                    <span class="badge bg-success">Lunas</span>
                                </td>
                            </tr>
                            <tr>
                                <td>5 Mar 2024</td>
                                <td>Istirahat 2</td>
                                <td>Nasi Goreng Sehat</td>
                                <td class="text-end">1 item</td>
                                <td class="text-end">Rp 15.000</td>
                                <td>
                                    <span class="badge badge-takeaway">Takeaway</span>
                                </td>
                                <td>
                                    <span class="badge bg-success">Lunas</span>
                                </td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr class="table-light">
                                <td colspan="4" class="text-end">
                                    <strong>Total 3 transaksi terakhir:</strong>
                                </td>
                                <td class="text-end">
                                    <strong>Rp 58.000</strong>
                                </td>
                                <td colspan="2"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="card-footer">
                <div class="text-center">
                    <small class="text-muted">Menampilkan 3 dari 47 transaksi</small>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Initialize Chart
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('activityChart').getContext('2d');
            
            const activityChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Januari', 'Februari', 'Maret'],
                    datasets: [{
                        label: 'Jumlah Transaksi',
                        data: [15, 22, 10],
                        backgroundColor: [
                            'rgba(1, 48, 35, 0.7)',
                            'rgba(1, 84, 56, 0.7)',
                            'rgba(0, 200, 150, 0.7)'
                        ],
                        borderColor: [
                            'rgba(1, 48, 35, 1)',
                            'rgba(1, 84, 56, 1)',
                            'rgba(0, 200, 150, 1)'
                        ],
                        borderWidth: 1,
                        borderRadius: 6,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)'
                            },
                            ticks: {
                                stepSize: 5
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
            
            window.addEventListener('resize', function() {
                activityChart.resize();
            });
        });
    </script>
</body>
</html>