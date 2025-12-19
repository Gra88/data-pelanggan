<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pelanggan - Kantin Sehat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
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
        
        .btn-primary:hover {
            background-color: var(--primary-light);
            border-color: var(--primary-light);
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
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-block;
        }
        
        .status-aktif {
            background-color: rgba(39, 174, 96, 0.15);
            color: var(--success-color);
        }
        
        .status-nonaktif {
            background-color: rgba(231, 76, 60, 0.15);
            color: var(--danger-color);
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
        
        .table-hover tbody tr:hover {
            background-color: rgba(1, 48, 35, 0.03);
        }
        
        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        
        /* Mobile Card View */
        .mobile-card {
            display: none;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
            background-color: white;
        }
        
        .mobile-card-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.75rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }
        
        .mobile-label {
            font-weight: 500;
            color: var(--text-light);
            min-width: 100px;
        }
        
        .mobile-value {
            text-align: right;
            flex-grow: 1;
            color: var(--text-color);
        }
        
        /* Stats Cards */
        .stats-card {
            text-align: center;
            padding: 1rem;
            border-radius: 10px;
            background-color: white;
            border: 1px solid var(--border-color);
            margin-bottom: 1rem;
        }
        
        /* Filter Section */
        .filter-card {
            background-color: #f8fafc;
            border-radius: 10px;
            padding: 1.25rem;
            margin-bottom: 1.5rem;
        }
        
        .form-control, .form-select {
            border-radius: 8px;
            border: 1px solid var(--border-color);
            padding: 0.5rem 1rem;
        }
        
        /* Responsive Media Queries */
        @media (max-width: 768px) {
            body {
                padding: 0.5rem;
            }
            
            .header-section {
                padding: 1.25rem;
                text-align: center;
            }
            
            .header-section .btn {
                width: 100%;
                margin-top: 1rem;
            }
            
            .table-responsive {
                display: none;
            }
            
            .mobile-card {
                display: block;
            }
            
            .card-body {
                padding: 1rem;
            }
            
            .action-buttons {
                justify-content: center;
                margin-top: 0.5rem;
            }
            
            .stats-card {
                margin-bottom: 0.75rem;
            }
            
            .filter-card .row > div {
                margin-bottom: 0.75rem;
            }
        }
        
        @media (max-width: 576px) {
            .header-section {
                padding: 1rem;
            }
            
            .stats-card {
                padding: 0.75rem;
            }
            
            .action-buttons {
                flex-direction: column;
                width: 100%;
            }
            
            .action-buttons .btn {
                width: 100%;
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
                    <h2 class="mb-1">Data Pelanggan</h2>
                    <p class="mb-0 opacity-90">Kelola data pelanggan kantin sekolah</p>
                </div>
                <a href="add.html" class="btn btn-light mt-2 mt-md-0">
                    <i class="bi bi-plus-circle me-1"></i>Tambah Pelanggan
                </a>
            </div>
        </div>
        
        <!-- Stats Summary -->
        <div class="row">
            <div class="col-md-3 col-6">
                <div class="stats-card">
                    <div class="number fs-5 fw-bold text-primary">25</div>
                    <div class="label text-muted small">Total Pelanggan</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stats-card">
                    <div class="number fs-5 fw-bold text-primary">18</div>
                    <div class="label text-muted small">Pelanggan Aktif</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stats-card">
                    <div class="number fs-5 fw-bold text-primary">7</div>
                    <div class="label text-muted small">Pelanggan Nonaktif</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stats-card">
                    <div class="number fs-5 fw-bold text-primary">Rp 1.460.000</div>
                    <div class="label text-muted small">Total Transaksi</div>
                </div>
            </div>
        </div>
        
        <!-- Filter Section -->
        <div class="filter-card">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" class="form-control" id="searchInput" placeholder="Cari nama, NISN, atau kelas...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select class="form-select" id="filterStatus">
                        <option value="">Semua Status</option>
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-primary w-100" onclick="resetFilter()">
                        <i class="bi bi-arrow-clockwise me-1"></i>Reset
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="card">
            <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
                <h5 class="mb-2 mb-md-0">
                    <i class="bi bi-people me-2"></i>Daftar Pelanggan
                </h5>
                <div class="text-md-end text-start">
                    <span class="badge bg-secondary">Total: 25 pelanggan</span>
                </div>
            </div>
            
            <!-- Desktop Table View -->
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover" id="pelangganTable">
                        <thead>
                            <tr>
                                <th width="50">No</th>
                                <th>NISN</th>
                                <th>Nama</th>
                                <th>Kelas</th>
                                <th>Jurusan</th>
                                <th>No. Telepon</th>
                                <th>Status</th>
                                <th>Total Transaksi</th>
                                <th width="200">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>1234567890</td>
                                <td>Verstappen</td>
                                <td>X</td>
                                <td>Teknik Mesin</td>
                                <td>081234567890</td>
                                <td>
                                    <span class="status-badge status-aktif">Aktif</span>
                                </td>
                                <td>Rp 450.000</td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{route('detail')}}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{route('form')}}" class="btn btn-sm btn-outline-success">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="{{route('transaksi')}}" class="btn btn-sm btn-outline-warning">
                                            <i class="bi bi-cash"></i>
                                        </a>
                                        <a href="?nisn=1234567890" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            
                            
                        </tbody>
                    </table>
                </div>
                
                <!-- Mobile Card View -->
                <div id="mobileView">
                    <!-- Mobile Card 1 -->
                    <div class="mobile-card">
                        <div class="mobile-card-item">
                            <div class="mobile-label">Nama</div>
                            <div class="mobile-value">
                                <strong>Ahmad Rizki</strong>
                                <span class="status-badge status-aktif ms-2">Aktif</span>
                            </div>
                        </div>
                        <div class="mobile-card-item">
                            <div class="mobile-label">NISN</div>
                            <div class="mobile-value">1234567890</div>
                        </div>
                        <div class="mobile-card-item">
                            <div class="mobile-label">Kelas/Jurusan</div>
                            <div class="mobile-value">12 / IPA</div>
                        </div>
                        <div class="mobile-card-item">
                            <div class="mobile-label">Telepon</div>
                            <div class="mobile-value">081234567890</div>
                        </div>
                        <div class="mobile-card-item">
                            <div class="mobile-label">Total Transaksi</div>
                            <div class="mobile-value">Rp 450.000</div>
                        </div>
                        <div class="action-buttons mt-3">
                            <a href="detail.html" class="btn btn-sm btn-outline-primary w-100 mb-1">
                                <i class="bi bi-eye me-1"></i>Detail
                            </a>
                            <a href="edit.html" class="btn btn-sm btn-outline-success w-100 mb-1">
                                <i class="bi bi-pencil me-1"></i>Edit
                            </a>
                            <a href="transaksi.html?nisn=1234567890" class="btn btn-sm btn-outline-warning w-100">
                                <i class="bi bi-cash me-1"></i>Transaksi
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Pagination -->
            <div class="card-footer">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                    <div class="mb-2 mb-md-0">Menampilkan 3 dari 25 data</div>
                    <nav>
                        <ul class="pagination pagination-sm mb-0">
                            <li class="page-item disabled">
                                <a class="page-link" href="#">
                                    <i class="bi bi-chevron-left"></i>
                                </a>
                            </li>
                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                            <li class="page-item"><a class="page-link" href="#">4</a></li>
                            <li class="page-item"><a class="page-link" href="#">5</a></li>
                            <li class="page-item">
                                <a class="page-link" href="#">
                                    <i class="bi bi-chevron-right"></i>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // filter dan pencarian
        document.getElementById('searchInput').addEventListener('input', function(e) {
            filterTable();
        });
        
        document.getElementById('filterStatus').addEventListener('change', function(e) {
            filterTable();
        });
        
        function filterTable() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const statusFilter = document.getElementById('filterStatus').value;
            
            // filter untuk desktop view
            const rows = document.querySelectorAll('#pelangganTable tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                const status = row.querySelector('.status-badge').textContent.toLowerCase();
                
                const matchesSearch = text.includes(searchTerm);
                const matchesStatus = !statusFilter || status.includes(statusFilter);
                
                if (matchesSearch && matchesStatus) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
            
            // filter untuk mobile view
            const mobileCards = document.querySelectorAll('.mobile-card');
            mobileCards.forEach(card => {
                const text = card.textContent.toLowerCase();
                const status = card.querySelector('.status-badge').textContent.toLowerCase();
                
                const matchesSearch = text.includes(searchTerm);
                const matchesStatus = !statusFilter || status.includes(statusFilter);
                
                if (matchesSearch && matchesStatus) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }
        
        function resetFilter() {
            document.getElementById('searchInput').value = '';
            document.getElementById('filterStatus').value = '';
            filterTable();
        }
        
        // inisialisasi tampilan responsif
        function initResponsiveView() {
            const mobileView = document.getElementById('mobileView');
            const tableContainer = document.querySelector('.table-responsive');
            
            if (window.innerWidth <= 768) {
                if (mobileView) mobileView.style.display = 'block';
                if (tableContainer) tableContainer.style.display = 'none';
            } else {
                if (mobileView) mobileView.style.display = 'none';
                if (tableContainer) tableContainer.style.display = 'block';
            }
        }
        
        // jalankan saat load dan resize
        window.addEventListener('load', initResponsiveView);
        window.addEventListener('resize', initResponsiveView);
    </script>
</body>
</html>