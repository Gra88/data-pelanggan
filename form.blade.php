<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pelanggan - Kantin Sehat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #013023;
            --primary-light: #015438;
            --secondary-color: #00c896;
            --accent-color: #ff6b6b;
            --light-bg: #f8fff9;
            --text-color: #2d3748;
            --text-light: #718096;
            --border-color: #e2e8f0;
        }
        
        body {
            background-color: #f7fafc;
            color: var(--text-color);
            padding-top: 1rem;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        
        .container-wrapper {
            max-width: 1000px;
            margin: 0 auto;
            padding: 0 1rem;
        }
        
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            background-color: white;
            margin-bottom: 1.5rem;
        }
        
        .card-header {
            background-color: var(--primary-color);
            color: white;
            border-bottom: none;
            padding: 1rem 1.5rem;
            border-radius: 12px 12px 0 0;
        }
        
        .card-header h5 {
            margin: 0;
            font-weight: 600;
        }
        
        .card-body {
            padding: 1.5rem;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            border-radius: 8px;
            padding: 0.5rem 1.5rem;
            font-weight: 500;
        }
        
        .btn-primary:hover {
            background-color: var(--primary-light);
            border-color: var(--primary-light);
        }
        
        .btn-secondary {
            background-color: #e2e8f0;
            border-color: #e2e8f0;
            color: var(--text-color);
            border-radius: 8px;
            padding: 0.5rem 1.5rem;
            font-weight: 500;
        }
        
        .btn-secondary:hover {
            background-color: #cbd5e0;
            border-color: #cbd5e0;
        }
        
        .form-control, .form-select {
            border-radius: 8px;
            padding: 0.6rem 1rem;
            border: 1px solid var(--border-color);
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 2px rgba(0, 200, 150, 0.1);
        }
        
        .form-control:disabled, .form-control[readonly] {
            background-color: #f8fafc;
            border-color: #e2e8f0;
            color: var(--text-light);
        }
        
        .form-label {
            font-weight: 500;
            margin-bottom: 0.5rem;
            color: var(--text-color);
        }
        
        .alert {
            border-radius: 8px;
            border: none;
            padding: 0.8rem 1rem;
        }
        
        .alert-danger {
            background-color: #fff5f5;
            color: #c53030;
        }
        
        .alert-success {
            background-color: #f0fff4;
            color: #22543d;
        }
        
        .header-section {
            background-color: var(--primary-color);
            border-radius: 12px;
            padding: 1.5rem;
            color: white;
            margin-bottom: 1.5rem;
        }
        
        .header-section h2 {
            color: white;
            margin-bottom: 0.5rem;
            font-size: 1.5rem;
        }
        
        .section-divider {
            margin: 1.5rem 0;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid var(--border-color);
        }
        
        .section-divider h6 {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        
        .input-group .btn {
            border-radius: 0 8px 8px 0;
        }
        
        .input-group .form-control {
            border-radius: 8px 0 0 8px;
        }
        
        .info-text {
            font-size: 0.875rem;
            color: var(--text-light);
            margin-top: 0.25rem;
        }
        
        .action-buttons {
            display: flex;
            justify-content: space-between;
            padding-top: 1.5rem;
            border-top: 1px solid var(--border-color);
            margin-top: 1rem;
        }
        
        @media (max-width: 768px) {
            .card-body {
                padding: 1.25rem;
            }
            
            .header-section {
                padding: 1.25rem;
            }
            
            .action-buttons {
                flex-direction: column;
                gap: 0.75rem;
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
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-1">Tambah Pelanggan Baru</h2>
                    <p class="mb-0" style="opacity: 0.9;">Isi NISN untuk mengisi data otomatis, atau isi manual</p>
                </div>
                <a href="index.html" class="btn btn-light btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
        </div>
        
        <!-- Form Section -->
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-person-plus me-2"></i>Form Data Pelanggan</h5>
            </div>
            <div class="card-body">
                <form id="formTambahPelanggan">
                    <!-- Input NISN -->
                    <div class="mb-4">
                        <label for="nisn" class="form-label">NISN</label>
                        <div class="input-group">
                            <input type="text" 
                                   class="form-control" 
                                   id="nisn" 
                                   placeholder="Masukkan NISN (10 digit)"
                                   maxlength="10">
                            <button class="btn btn-primary" type="button" id="btnCariNISN">
                                <i class="bi bi-search me-1"></i>Cari
                            </button>
                        </div>
                        <div class="info-text">
                            Kosongkan jika tidak diketahui atau ingin input manual
                        </div>
                        
                        <!-- Status Pencarian -->
                        <div class="mt-2">
                            <div class="alert alert-danger d-none" id="errorAlert">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                NISN tidak ditemukan. Silakan isi data secara manual.
                            </div>
                            <div class="alert alert-success d-none" id="successAlert">
                                <i class="bi bi-check-circle me-2"></i>
                                Data ditemukan! Informasi pelanggan telah diisi.
                            </div>
                        </div>
                    </div>
                    
                    <!-- Informasi Pelanggan -->
                    <div class="section-divider">
                        <h6>Informasi Pelanggan</h6>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <input type="text" 
                                   class="form-control" 
                                   id="nama" 
                                   placeholder="Masukkan nama lengkap"
                                   required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Kelas</label>
                            <select class="form-select" id="status" required>
                                <option value="">Pilih kelas</option>
                                <option value="#">X</option>
                                <option value="#">XI</option>
                                <option value="#">XII</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Jurusan</label>
                            <select class="form-select" id="status" required>
                                <option value="">Pilih Jurusan</option>
                                <option value="#">Teknik Komputer Jaringan</option>
                                <option value="#">Rekayasa Perangkat Lunak</option>
                                <option value="#">Perhotelan</option>
                                <option value="#">Teknik Mesin</option>
                                <option value="#">perkantoran</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="telepon" class="form-label">No. Telepon</label>
                            <input type="text" 
                                   class="form-control" 
                                   id="telepon" 
                                   placeholder="Contoh: 081234567890"
                                   required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" 
                                   class="form-control" 
                                   id="email" 
                                   placeholder="nama@email.com">
                        </div>
                    </div>
                    
                    <!-- Informasi Tambahan -->
                    <div class="section-divider">
                        <h6>Informasi Tambahan</h6>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status Pelanggan</label>
                            <select class="form-select" id="status" required>
                                <option value="">Pilih Status</option>
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="hargaTerakhir" class="form-label">Harga Pembelian Terakhir (Rp)</label>
                            <input type="number" 
                                   class="form-control" 
                                   id="hargaTerakhir" 
                                   placeholder="Masukkan harga pembelian terakhir"
                                   min="0" step="1000">
                            <div class="info-text">
                                Harga pembelian terakhir pelanggan di kantin
                            </div>
                        </div>
                        
                        <div class="col-12 mb-3">
                            <label for="catatan" class="form-label">Catatan</label>
                            <textarea class="form-control" 
                                      id="catatan" 
                                      rows="3"
                                      placeholder="Contoh: Alergi makanan, vegetarian, dll."></textarea>
                            <div class="info-text">
                                Informasi tambahan untuk pelayanan kantin
                            </div>
                        </div>
                    </div>
                    
                    <div class="action-buttons">
                        <a href="index.html" class="btn btn-secondary">
                            <i class="bi bi-x-circle me-1"></i>Batal
                        </a>
                        <button type="submit" class="btn btn-primary" id="btnSubmit">
                            <i class="bi bi-save me-1"></i>Simpan Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Database simulasi
        const databaseSiswa = {
            "1234567890": {
                nama: "Ahmad Rizki",
                kelas: "12",
                jurusan: "RPL",
                telepon: "081234567890",
                email: "ahmad.rizki@sekolah.id"
            },
            "1234567891": {
                nama: "Siti Aisyah",
                kelas: "11",
                jurusan: "RPL",
                telepon: "081234567891",
                email: "siti.aisyah@sekolah.id"
            },
            "1234567892": {
                nama: "Budi Santoso",
                kelas: "10",
                jurusan: "RPL",
                telepon: "081234567892",
                email: "budi.santoso@sekolah.id"
            }
        };
        
        // Elemen DOM
        const nisnInput = document.getElementById('nisn');
        const btnCariNISN = document.getElementById('btnCariNISN');
        const errorAlert = document.getElementById('errorAlert');
        const successAlert = document.getElementById('successAlert');
        
        // Fungsi cari NISN
        function cariNISN() {
            const nisn = nisnInput.value.trim();
            
            // Jika NISN kosong, reset alert dan biarkan form manual
            if (!nisn) {
                errorAlert.classList.add('d-none');
                successAlert.classList.add('d-none');
                resetAutoFields();
                return;
            }
            
            // Validasi format NISN
            if (nisn.length !== 10 || !/^\d+$/.test(nisn)) {
                alert('NISN harus 10 digit angka');
                nisnInput.focus();
                return;
            }
            
            // Reset alert
            errorAlert.classList.add('d-none');
            successAlert.classList.add('d-none');
            
            // Simulasi delay pencarian
            setTimeout(() => {
                if (databaseSiswa[nisn]) {
                    // Data ditemukan
                    const data = databaseSiswa[nisn];
                    
                    // Isi form otomatis
                    document.getElementById('nama').value = data.nama;
                    document.getElementById('kelas').value = data.kelas;
                    document.getElementById('jurusan').value = data.jurusan;
                    document.getElementById('telepon').value = data.telepon;
                    document.getElementById('email').value = data.email || '';
                    
                    // Tampilkan success alert
                    successAlert.classList.remove('d-none');
                    
                    // Auto-focus ke status
                    document.getElementById('status').focus();
                } else {
                    // Data tidak ditemukan
                    errorAlert.classList.remove('d-none');
                    
                    // Reset field yang otomatis
                    resetAutoFields();
                }
            }, 500);
        }
        
        // Fungsi reset field otomatis
        function resetAutoFields() {
            document.getElementById('nama').value = '';
            document.getElementById('kelas').value = '';
            document.getElementById('jurusan').value = '';
            document.getElementById('telepon').value = '';
            document.getElementById('email').value = '';
        }
        
        // Event Listeners
        btnCariNISN.addEventListener('click', cariNISN);
        
        nisnInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                cariNISN();
            }
        });
        
        // Validasi form submit
        document.getElementById('formTambahPelanggan').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Ambil data dari form
            const data = {
                nisn: nisnInput.value.trim(),
                nama: document.getElementById('nama').value.trim(),
                kelas: document.getElementById('kelas').value.trim(),
                jurusan: document.getElementById('jurusan').value.trim(),
                telepon: document.getElementById('telepon').value.trim(),
                email: document.getElementById('email').value.trim(),
                status: document.getElementById('status').value,
                hargaTerakhir: document.getElementById('hargaTerakhir').value,
                catatan: document.getElementById('catatan').value.trim()
            };
            
            // Validasi data wajib
            if (!data.nama || !data.kelas || !data.jurusan || !data.telepon || !data.status) {
                alert('Harap lengkapi semua field yang wajib diisi');
                return;
            }
            
            console.log('Data yang akan disimpan:', data);
            
            // Tampilkan konfirmasi
            if (confirm('Simpan data pelanggan ini?')) {
                alert('Data pelanggan berhasil disimpan!');
                window.location.href = 'index.html';
            }
        });
    </script>
</body>
</html>