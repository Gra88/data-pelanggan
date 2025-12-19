<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi - Kantin Sehat</title>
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
            max-width: 1200px;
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
        
        .form-control, .form-select {
            border-radius: 8px;
            padding: 0.6rem 1rem;
            border: 1px solid var(--border-color);
        }
        
        .form-label {
            font-weight: 500;
            margin-bottom: 0.5rem;
            color: var(--text-color);
        }
        
        .header-section {
            background-color: var(--primary-color);
            border-radius: 12px;
            padding: 1.5rem;
            color: white;
            margin-bottom: 1.5rem;
        }
        
        .section-divider {
            margin: 1.5rem 0;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid var(--border-color);
        }
        
        .action-buttons {
            display: flex;
            justify-content: space-between;
            padding-top: 1.5rem;
            border-top: 1px solid var(--border-color);
            margin-top: 1rem;
        }
        
        .customer-info {
            background-color: #f8fafc;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .total-section {
            background-color: #f0fff4;
            border: 1px solid #d5f4e6;
            border-radius: 8px;
            padding: 1.5rem;
            margin-top: 1.5rem;
        }
        
        .menu-item {
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
            background-color: #fafafa;
        }
        
        .btn-remove-menu {
            color: #e74c3c;
            background: none;
            border: none;
            font-size: 1.2rem;
            padding: 0;
        }
        
        .time-option {
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 0.75rem;
            margin-bottom: 0.5rem;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .time-option:hover {
            border-color: var(--primary-color);
            background-color: #f8fff9;
        }
        
        .time-option.active {
            border-color: var(--primary-color);
            background-color: rgba(1, 48, 35, 0.1);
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
            
            .menu-item .row > div {
                margin-bottom: 0.5rem;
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
                    <h2 class="mb-1">Tambah Transaksi Baru</h2>
                    <p class="mb-0 opacity-90">Catat transaksi pembelian pelanggan</p>
                </div>
                <a href="detail.html" class="btn btn-light btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
        </div>
        
        <!-- Customer Info -->
        <div class="customer-info">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="fw-bold text-primary mb-1">Verstappen</div>
                    <div class="text-muted small">
                        NISN: 1234567890
                    </div>
                    <div class="text-muted small">
                        Kelas: X
                    </div>
                    <div class="text-muted small">
                        Jurusan: Teknik Mesin
                    </div>
                </div>
                <div class="col-md-4 text-md-end">
                    <div class="text-muted small">Transaksi Terakhir:</div>
                    <div class="fw-bold">Rp 25.000 (10 Mar 2024)</div>
                </div>
            </div>
        </div>
        
        <!-- Form Section -->
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-cart-plus me-2"></i>Form Transaksi</h5>
            </div>
            <div class="card-body">
                <form id="formTransaksi">
                    <!-- Informasi Transaksi -->
                    <div class="section-divider">
                        <h6>Informasi Transaksi</h6>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="tanggal" class="form-label">Tanggal</label>
                            <input type="date" class="form-control" id="tanggal" required>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Waktu</label>
                            <div>
                                <div class="time-option" onclick="selectTime('istirahat-1')" id="time-istirahat-1">
                                    <div class="fw-bold">Jam Istirahat 1</div>
                                </div>
                                <div class="time-option" onclick="selectTime('istirahat-2')" id="time-istirahat-2">
                                    <div class="fw-bold">Jam Istirahat 2</div>
                                </div>
                                <input type="hidden" id="waktu" required>
                            </div>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Tipe Pesanan</label>
                            <div>
                                <div class="time-option" onclick="selectType('takeaway')" id="type-takeaway">
                                    <div class="fw-bold">Takeaway</div>
                                    <div class="text-muted small">Bungkus bawa pulang</div>
                                </div>
                                <div class="time-option" onclick="selectType('diantar')" id="type-diantar">
                                    <div class="fw-bold">Diantar</div>
                                    <div class="text-muted small">Diantar ke kelas</div>
                                </div>
                                <input type="hidden" id="tipe_pesanan" required>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status Pembayaran</label>
                            <select class="form-select" id="status" required>
                                <option value="">Pilih Status</option>
                                <option value="lunas">Lunas</option>
                                <option value="belum_lunas">Belum Lunas</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="catatan" class="form-label">Catatan Khusus</label>
                            <input type="text" class="form-control" id="catatan" placeholder="Contoh: Kurangi pedas, tambah telur">
                        </div>
                    </div>
                    
                    <!-- Menu Items -->
                    <div class="section-divider d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">Menu yang Dipesan</h6>
                        <button type="button" class="btn btn-sm btn-primary" onclick="tambahMenu()">
                            <i class="bi bi-plus me-1"></i>Tambah Menu
                        </button>
                    </div>
                    
                    <div id="menuItems">
                        <!-- Menu item pertama -->
                        <div class="menu-item" id="menu-item-1">
                            <div class="row align-items-center">
                                <div class="col-md-5 mb-2">
                                    <label class="form-label">Nama Menu</label>
                                    <input type="text" class="form-control menu-nama" placeholder="Contoh: Nasi Goreng Sehat" required>
                                </div>
                                <div class="col-md-2 mb-2">
                                    <label class="form-label">Jumlah</label>
                                    <input type="number" class="form-control menu-jumlah" min="1" value="1" required>
                                </div>
                                <div class="col-md-3 mb-2">
                                    <label class="form-label">Harga Satuan (Rp)</label>
                                    <input type="number" class="form-control menu-harga" min="0" placeholder="15000" required>
                                </div>
                                <div class="col-md-2 mb-2 text-end">
                                    <label class="form-label d-none d-md-block">&nbsp;</label>
                                    <button type="button" class="btn-remove-menu" onclick="hapusMenu(1)" disabled>
                                        <i class="bi bi-x-circle"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Total Section -->
                    <div class="total-section">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <div class="text-muted mb-1">Total Transaksi</div>
                                <div class="fs-4 fw-bold text-primary" id="totalAmount">Rp 0</div>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <button type="button" class="btn btn-outline-secondary me-2" onclick="hitungTotal()">
                                    <i class="bi bi-calculator me-1"></i>Hitung Total
                                </button>
                                <button type="button" class="btn btn-primary" onclick="hitungTotal()">
                                    <i class="bi bi-check-circle me-1"></i>Update Total
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="action-buttons">
                        <a href="detail.html" class="btn btn-secondary">
                            <i class="bi bi-x-circle me-1"></i>Batal
                        </a>
                        <button type="submit" class="btn btn-primary" id="btnSubmit">
                            <i class="bi bi-save me-1"></i>Simpan Transaksi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // set tanggal default
        document.addEventListener('DOMContentLoaded', function() {
            const now = new Date();
            const today = now.toISOString().split('T')[0];
            document.getElementById('tanggal').value = today;
            
            // set waktu default ke jam istirahat 2
            selectTime('istirahat-2');
            selectType('takeaway');
            
            // hitung total awal
            hitungTotal();
        });
        
        let menuCounter = 1;
        
        // fungsi tambah menu baru
        function tambahMenu() {
            menuCounter++;
            const newMenu = document.createElement('div');
            newMenu.className = 'menu-item';
            newMenu.id = 'menu-item-' + menuCounter;
            newMenu.innerHTML = `
                <div class="row align-items-center">
                    <div class="col-md-5 mb-2">
                        <label class="form-label">Nama Menu</label>
                        <input type="text" class="form-control menu-nama" placeholder="Contoh: Jus Jeruk" required>
                    </div>
                    <div class="col-md-2 mb-2">
                        <label class="form-label">Jumlah</label>
                        <input type="number" class="form-control menu-jumlah" min="1" value="1" required>
                    </div>
                    <div class="col-md-3 mb-2">
                        <label class="form-label">Harga Satuan (Rp)</label>
                        <input type="number" class="form-control menu-harga" min="0" placeholder="10000" required>
                    </div>
                    <div class="col-md-2 mb-2 text-end">
                        <label class="form-label d-none d-md-block">&nbsp;</label>
                        <button type="button" class="btn-remove-menu" onclick="hapusMenu(${menuCounter})">
                            <i class="bi bi-x-circle"></i>
                        </button>
                    </div>
                </div>
            `;
            document.getElementById('menuItems').appendChild(newMenu);
            
            // tambah event listener untuk auto-calculate
            const inputs = newMenu.querySelectorAll('.menu-jumlah, .menu-harga');
            inputs.forEach(input => {
                input.addEventListener('input', hitungTotal);
            });
            
            // enable tombol hapus di menu pertama
            if (menuCounter > 1) {
                document.querySelector('#menu-item-1 .btn-remove-menu').disabled = false;
            }
        }
        
        // fungsi hapus menu
        function hapusMenu(id) {
            const menuItem = document.getElementById('menu-item-' + id);
            if (menuItem) {
                menuItem.remove();
                hitungTotal();
                
                // disable tombol hapus di menu pertama jika cuma 1 menu
                const totalMenus = document.querySelectorAll('.menu-item').length;
                if (totalMenus === 1) {
                    document.querySelector('#menu-item-1 .btn-remove-menu').disabled = true;
                }
            }
        }
        
        // fungsi pilih waktu
        function selectTime(waktu) {
            document.querySelectorAll('.time-option').forEach(option => {
                option.classList.remove('active');
            });
            
            const selectedOption = document.getElementById('time-' + waktu);
            if (selectedOption) {
                selectedOption.classList.add('active');
                document.getElementById('waktu').value = waktu;
            }
        }
        
        // fungsi pilih tipe pesanan
        function selectType(tipe) {
            document.querySelectorAll('.time-option').forEach(option => {
                option.classList.remove('active');
            });
            
            const selectedOption = document.getElementById('type-' + tipe);
            if (selectedOption) {
                selectedOption.classList.add('active');
                document.getElementById('tipe_pesanan').value = tipe;
            }
        }
        
        // fungsi hitung total
        function hitungTotal() {
            let total = 0;
            
            document.querySelectorAll('.menu-item').forEach(item => {
                const jumlah = parseInt(item.querySelector('.menu-jumlah').value) || 0;
                const harga = parseInt(item.querySelector('.menu-harga').value) || 0;
                const subtotal = jumlah * harga;
                total += subtotal;
            });
            
            document.getElementById('totalAmount').textContent = 
                `Rp ${total.toLocaleString('id-ID')}`;
        }
        
        // validasi form submit
        document.getElementById('formTransaksi').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // ambil data menu
            const menuItems = [];
            document.querySelectorAll('.menu-item').forEach((item, index) => {
                const nama = item.querySelector('.menu-nama').value;
                const jumlah = parseInt(item.querySelector('.menu-jumlah').value);
                const harga = parseInt(item.querySelector('.menu-harga').value);
                
                menuItems.push({
                    nama: nama,
                    jumlah: jumlah,
                    harga: harga,
                    subtotal: jumlah * harga
                });
            });
            
            // validasi menu
            if (menuItems.length === 0) {
                alert('Minimal harus ada 1 menu yang dipesan');
                return;
            }
            
            // validasi data wajib
            const data = {
                tanggal: document.getElementById('tanggal').value,
                waktu: document.getElementById('waktu').value,
                tipe_pesanan: document.getElementById('tipe_pesanan').value,
                status: document.getElementById('status').value,
                catatan: document.getElementById('catatan').value,
                menu: menuItems,
                total: menuItems.reduce((sum, item) => sum + item.subtotal, 0)
            };
            
            if (!data.tanggal || !data.waktu || !data.tipe_pesanan || !data.status) {
                alert('Harap lengkapi semua informasi transaksi');
                return;
            }
            
            console.log('Data transaksi yang akan disimpan:', data);
            
            // tampilkan konfirmasi
            if (confirm(`Simpan transaksi dengan ${menuItems.length} menu sebesar Rp ${data.total.toLocaleString('id-ID')}?`)) {
                alert('Transaksi berhasil disimpan!');
                window.location.href = 'detail.html';
            }
        });
        
        // auto-calculate ketika input berubah
        document.addEventListener('input', function(e) {
            if (e.target.classList.contains('menu-jumlah') || e.target.classList.contains('menu-harga')) {
                hitungTotal();
            }
        });
    </script>
</body>
</html>