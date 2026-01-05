<?php include "header.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Karyawan - EXXNZZI Travel</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="bootstrap/css/dataTables.bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        /* Tambahkan beberapa style untuk data karyawan */
        .employee-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
            background-color: white;
        }
        
        .employee-card:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transform: translateY(-5px);
        }
        
        .employee-photo {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #1e3c72;
            margin-bottom: 15px;
        }
        
        .employee-info h4 {
            color: #1e3c72;
            margin-bottom: 10px;
        }
        
        .employee-info p {
            margin-bottom: 5px;
        }
        
        .badge-status {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
        }
        
        .status-active {
            background-color: #d4edda;
            color: #155724;
        }
        
        .status-inactive {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .action-buttons {
            margin-top: 15px;
        }
        
        /* Style untuk modal form karyawan */
        .form-section {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 15px;
        }
        
        /* Style untuk tabel data karyawan */
        .data-table {
            margin-top: 20px;
        }
        
        .data-table th {
            background-color: #1e3c72;
            color: white;
        }
        
        /* Warna untuk posisi/jabatan */
        .position-manager {
            color: #dc3545;
            font-weight: bold;
        }
        
        .position-supervisor {
            color: #007bff;
            font-weight: bold;
        }
        
        .position-staff {
            color: #28a745;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-inverse">
        <div class="container">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="Index.php">EXXNZZI Travel</a>
            </div>
            <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                <ul class="nav navbar-nav">
                    <li><a href="Index.php">Home</a></li>
                    <li><a href="tentang kami 2.php">Tentang Kami</a></li>
                    <li><a href="kontak.php">Kontak</a></li>
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Menu <span class="caret"></span></a>
                        <ul class="dropdown-menu">
                            <li><a href="prancis.html">Data Tiket</a></li>
                            <li><a href="italia 2.php">Data Hotel</a></li>
                            <li><a href="spanyol 1.php">Laporan</a></li>
                            <li><a href="jerman 3.php">Pengaturan</a></li>
                        </ul>
                    </li>
                </ul>
                <ul class="nav navbar-nav navbar-right">
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                            <span class="glyphicon glyphicon-user" aria-hidden="true"></span> Admin <span class="caret"></span>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="data.html">Data Karyawan</a></li>
                            <li><a href="login ya.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Modal Tambah Karyawan -->
    <div class="modal fade" id="addEmployeeModal" tabindex="-1" role="dialog" aria-labelledby="addEmployeeModalLabel">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title" id="addEmployeeModalLabel">Tambah Data Karyawan Baru</h4>
                </div>
                <form id="employeeForm">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-section">
                                    <h5>Data Pribadi</h5>
                                    <div class="form-group">
                                        <label for="nama">Nama Lengkap *</label>
                                        <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama lengkap" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="email">Email *</label>
                                        <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan email" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="telepon">Nomor Telepon *</label>
                                        <input type="tel" class="form-control" id="telepon" name="telepon" placeholder="Masukkan nomor telepon" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="alamat">Alamat *</label>
                                        <textarea class="form-control" id="alamat" name="alamat" rows="2" placeholder="Masukkan alamat" required></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-section">
                                    <h5>Data Karyawan</h5>
                                    <div class="form-group">
                                        <label for="nip">NIP *</label>
                                        <input type="text" class="form-control" id="nip" name="nip" placeholder="Masukkan NIP" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="jabatan">Jabatan *</label>
                                        <select class="form-control" id="jabatan" name="jabatan" required>
                                            <option value="">Pilih Jabatan</option>
                                            <option value="Manager">Manager</option>
                                            <option value="Supervisor">Supervisor</option>
                                            <option value="Staff">Staff</option>
                                            <option value="Driver">Driver</option>
                                            <option value="Cleaning Service">Cleaning Service</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="departemen">Departemen *</label>
                                        <select class="form-control" id="departemen" name="departemen" required>
                                            <option value="">Pilih Departemen</option>
                                            <option value="Marketing">Marketing</option>
                                            <option value="Operasional">Operasional</option>
                                            <option value="Finance">Finance</option>
                                            <option value="HRD">HRD</option>
                                            <option value="IT">IT</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="tanggal_masuk">Tanggal Masuk *</label>
                                        <input type="date" class="form-control" id="tanggal_masuk" name="tanggal_masuk" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Detail Karyawan -->
    <div class="modal fade" id="detailEmployeeModal" tabindex="-1" role="dialog" aria-labelledby="detailEmployeeModalLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title" id="detailEmployeeModalLabel">Detail Karyawan</h4>
                </div>
                <div class="modal-body">
                    <div class="text-center">
                        <img src="https://via.placeholder.com/150" alt="Foto Karyawan" class="employee-photo">
                        <h4 id="detailNama">Nama Karyawan</h4>
                        <p><strong>NIP:</strong> <span id="detailNip">123456</span></p>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Jabatan:</strong> <span id="detailJabatan" class="position-manager">Manager</span></p>
                            <p><strong>Departemen:</strong> <span id="detailDepartemen">Marketing</span></p>
                            <p><strong>Status:</strong> <span id="detailStatus" class="badge-status status-active">Aktif</span></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Email:</strong> <span id="detailEmail">karyawan@example.com</span></p>
                            <p><strong>Telepon:</strong> <span id="detailTelepon">081234567890</span></p>
                            <p><strong>Tanggal Masuk:</strong> <span id="detailTanggalMasuk">2023-01-01</span></p>
                        </div>
                    </div>
                    <p><strong>Alamat:</strong> <span id="detailAlamat">Jl. Contoh No. 123, Kota Contoh</span></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Konten Utama -->
    <div class="container" style="background-color:rgba(241, 246, 247, 0.8); padding:20px; margin-top:20px; border-radius:5px;">
        <h2 class="text-center" style="margin-bottom: 30px;">
            <i class="fas fa-users"></i> Data Karyawan EXXNZZI Travel
        </h2>
        
        <!-- Panel Kontrol -->
        <div class="panel panel-default">
            <div class="panel-heading">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="panel-title" style="display: inline;">
                            <i class="fas fa-database"></i> Daftar Karyawan
                        </h4>
                    </div>
                    <div class="col-md-6 text-right">
                        <button class="btn btn-success" data-toggle="modal" data-target="#addEmployeeModal">
                            <i class="fas fa-user-plus"></i> Tambah Karyawan
                        </button>
                        <button class="btn btn-info">
                            <i class="fas fa-print"></i> Cetak Laporan
                        </button>
                    </div>
                </div>
            </div>
            <div class="panel-body">
                <!-- Filter dan Pencarian -->
                <div class="row" style="margin-bottom: 20px;">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="filterDepartemen">Filter Departemen:</label>
                            <select class="form-control" id="filterDepartemen">
                                <option value="">Semua Departemen</option>
                                <option value="Marketing">Marketing</option>
                                <option value="Operasional">Operasional</option>
                                <option value="Finance">Finance</option>
                                <option value="HRD">HRD</option>
                                <option value="IT">IT</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="filterJabatan">Filter Jabatan:</label>
                            <select class="form-control" id="filterJabatan">
                                <option value="">Semua Jabatan</option>
                                <option value="Manager">Manager</option>
                                <option value="Supervisor">Supervisor</option>
                                <option value="Staff">Staff</option>
                                <option value="Driver">Driver</option>
                                <option value="Cleaning Service">Cleaning Service</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="searchEmployee">Cari Karyawan:</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="searchEmployee" placeholder="Cari berdasarkan nama, NIP, atau email...">
                                <span class="input-group-btn">
                                    <button class="btn btn-primary" type="button">
                                        <i class="fas fa-search"></i> Cari
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabel Data Karyawan -->
                <div class="table-responsive">
                    <table class="table table-striped table-bordered data-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>NIP</th>
                                <th>Nama</th>
                                <th>Jabatan</th>
                                <th>Departemen</th>
                                <th>Email</th>
                                <th>Telepon</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Contoh Data Karyawan 1 -->
                            <tr>
                                <td>1</td>
                                <td>EMP001</td>
                                <td>Budi Santoso</td>
                                <td><span class="position-manager">Manager</span></td>
                                <td>Marketing</td>
                                <td>budi@exxnzzi.com</td>
                                <td>081234567890</td>
                                <td><span class="badge-status status-active">Aktif</span></td>
                                <td>
                                    <button class="btn btn-xs btn-info" data-toggle="modal" data-target="#detailEmployeeModal" onclick="showDetail('Budi Santoso', 'EMP001', 'Manager', 'Marketing', 'Aktif', 'budi@exxnzzi.com', '081234567890', '2022-01-15', 'Jl. Merdeka No. 123')">
                                        <i class="fas fa-eye"></i> Detail
                                    </button>
                                    <button class="btn btn-xs btn-warning">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <button class="btn btn-xs btn-danger">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </td>
                            </tr>
                            <!-- Contoh Data Karyawan 2 -->
                            <tr>
                                <td>2</td>
                                <td>EMP002</td>
                                <td>Siti Aminah</td>
                                <td><span class="position-supervisor">Supervisor</span></td>
                                <td>Operasional</td>
                                <td>siti@exxnzzi.com</td>
                                <td>081234567891</td>
                                <td><span class="badge-status status-active">Aktif</span></td>
                                <td>
                                    <button class="btn btn-xs btn-info" data-toggle="modal" data-target="#detailEmployeeModal" onclick="showDetail('Siti Aminah', 'EMP002', 'Supervisor', 'Operasional', 'Aktif', 'siti@exxnzzi.com', '081234567891', '2022-03-20', 'Jl. Sudirman No. 456')">
                                        <i class="fas fa-eye"></i> Detail
                                    </button>
                                    <button class="btn btn-xs btn-warning">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <button class="btn btn-xs btn-danger">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </td>
                            </tr>
                            <!-- Contoh Data Karyawan 3 -->
                            <tr>
                                <td>3</td>
                                <td>EMP003</td>
                                <td>Rudi Hartono</td>
                                <td><span class="position-staff">Staff</span></td>
                                <td>Finance</td>
                                <td>rudi@exxnzzi.com</td>
                                <td>081234567892</td>
                                <td><span class="badge-status status-active">Aktif</span></td>
                                <td>
                                    <button class="btn btn-xs btn-info" data-toggle="modal" data-target="#detailEmployeeModal" onclick="showDetail('Rudi Hartono', 'EMP003', 'Staff', 'Finance', 'Aktif', 'rudi@exxnzzi.com', '081234567892', '2022-05-10', 'Jl. Thamrin No. 789')">
                                        <i class="fas fa-eye"></i> Detail
                                    </button>
                                    <button class="btn btn-xs btn-warning">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <button class="btn btn-xs btn-danger">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </td>
                            </tr>
                            <!-- Tambahkan data karyawan lain di sini -->
                        </tbody>
                    </table>
                </div>

                <!-- Statistik Karyawan -->
                <div class="row" style="margin-top: 30px;">
                    <div class="col-md-3 col-sm-6">
                        <div class="employee-card text-center">
                            <h3><i class="fas fa-users text-primary"></i> 25</h3>
                            <p>Total Karyawan</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="employee-card text-center">
                            <h3><i class="fas fa-user-check text-success"></i> 23</h3>
                            <p>Karyawan Aktif</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="employee-card text-center">
                            <h3><i class="fas fa-user-times text-danger"></i> 2</h3>
                            <p>Karyawan Non-Aktif</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="employee-card text-center">
                            <h3><i class="fas fa-chart-line text-info"></i> 5</h3>
                            <p>Karyawan Baru (30 Hari)</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section Informasi -->
    <section class="banner" style="padding: 80px 0; background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%); color: white; text-align: center; position: relative; overflow: hidden;">
        <div class="container">
            <h2 style="font-size: 2.5rem; margin-bottom: 20px;">Sistem Manajemen Karyawan</h2>
            <p style="font-size: 1.2rem; margin-bottom: 30px; max-width: 700px; margin-left: auto; margin-right: auto;">
                Kelola data karyawan dengan mudah dan efisien. Pantau perkembangan tim Anda dalam satu sistem terintegrasi.
            </p>
        </div>
    </section>

    <!-- Footer -->
    <footer style="background-color: #1f2937; color: white; padding: 60px 0 20px;">
        <div class="container">
            <div class="row" style="margin-bottom: 40px;">
                <div class="col-md-3">
                    <a href="Index.php" style="font-size: 1.8rem; font-weight: 700; color: #2563eb; display: flex; align-items: center;">
                        <span style="color: white;">EXXNZZI Travel</span>
                    </a>
                    <p style="color: #d1d5db; margin-top: 20px;">Sistem Manajemen Karyawan untuk perusahaan travel terkemuka.</p>
                    <div style="display: flex; gap: 15px; margin-top: 20px;">
                        <a href="#" style="width: 40px; height: 40px; border-radius: 50%; background-color: #374151; display: flex; align-items: center; justify-content: center;"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" style="width: 40px; height: 40px; border-radius: 50%; background-color: #374151; display: flex; align-items: center; justify-content: center;"><i class="fab fa-twitter"></i></a>
                        <a href="#" style="width: 40px; height: 40px; border-radius: 50%; background-color: #374151; display: flex; align-items: center; justify-content: center;"><i class="fab fa-instagram"></i></a>
                        <a href="#" style="width: 40px; height: 40px; border-radius: 50%; background-color: #374151; display: flex; align-items: center; justify-content: center;"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-md-3">
                    <h3 style="font-size: 1.2rem; margin-bottom: 20px; position: relative; padding-bottom: 10px; border-bottom: 2px solid #2563eb;">Menu Utama</h3>
                    <ul style="list-style: none; padding: 0;">
                        <li style="margin-bottom: 10px;"><a href="Index.php" style="color: #d1d5db;">Dashboard</a></li>
                        <li style="margin-bottom: 10px;"><a href="data.html" style="color: #d1d5db;">Data Karyawan</a></li>
                        <li style="margin-bottom: 10px;"><a href="tentang kami 2.php" style="color: #d1d5db;">Tentang Perusahaan</a></li>
                        <li style="margin-bottom: 10px;"><a href="kontak.php" style="color: #d1d5db;">Kontak HRD</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h3 style="font-size: 1.2rem; margin-bottom: 20px; position: relative; padding-bottom: 10px; border-bottom: 2px solid #2563eb;">Departemen</h3>
                    <ul style="list-style: none; padding: 0;">
                        <li style="margin-bottom: 10px;"><a href="#" style="color: #d1d5db;">Marketing</a></li>
                        <li style="margin-bottom: 10px;"><a href="#" style="color: #d1d5db;">Operasional</a></li>
                        <li style="margin-bottom: 10px;"><a href="#" style="color: #d1d5db;">Finance</a></li>
                        <li style="margin-bottom: 10px;"><a href="#" style="color: #d1d5db;">HRD</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h3 style="font-size: 1.2rem; margin-bottom: 20px; position: relative; padding-bottom: 10px; border-bottom: 2px solid #2563eb;">Kontak HRD</h3>
                    <div>
                        <p style="color: #d1d5db; margin-bottom: 15px; display: flex; align-items: flex-start; gap: 10px;">
                            <i class="fas fa-map-marker-alt"></i> Jl. Perusahaan No. 123, Jakarta
                        </p>
                        <p style="color: #d1d5db; margin-bottom: 15px; display: flex; align-items: flex-start; gap: 10px;">
                            <i class="fas fa-phone-alt"></i> (021) 1234-5678
                        </p>
                        <p style="color: #d1d5db; margin-bottom: 15px; display: flex; align-items: flex-start; gap: 10px;">
                            <i class="fas fa-envelope"></i> hrd@exxnzzitravel.com
                        </p>
                        <p style="color: #d1d5db; margin-bottom: 15px; display: flex; align-items: flex-start; gap: 10px;">
                            <i class="fas fa-clock"></i> Senin - Jumat, 08:00 - 17:00
                        </p>
                    </div>
                </div>
            </div>
            <div class="text-center" style="padding-top: 20px; border-top: 1px solid #374151; color: #9ca3af; font-size: 0.9rem;">
                <p>&copy; 2025 EXXNZZI Travel. Semua Hak Dilindungi Undang-Undang.</p>
                <p>Sistem Manajemen Karyawan v1.0</p>
            </div>
        </div>
    </footer>

    <script src="bootstrap/js/jQuery.js"></script>
    <script src="bootstrap/js/bootstrap.min.js"></script>
    <script>
        // Fungsi untuk menampilkan detail karyawan
        function showDetail(nama, nip, jabatan, departemen, status, email, telepon, tanggalMasuk, alamat) {
            document.getElementById('detailNama').textContent = nama;
            document.getElementById('detailNip').textContent = nip;
            document.getElementById('detailJabatan').textContent = jabatan;
            document.getElementById('detailDepartemen').textContent = departemen;
            document.getElementById('detailStatus').textContent = status;
            document.getElementById('detailEmail').textContent = email;
            document.getElementById('detailTelepon').textContent = telepon;
            document.getElementById('detailTanggalMasuk').textContent = tanggalMasuk;
            document.getElementById('detailAlamat').textContent = alamat;
            
            // Set kelas untuk jabatan
            var jabatanElement = document.getElementById('detailJabatan');
            jabatanElement.className = '';
            if (jabatan === 'Manager') {
                jabatanElement.classList.add('position-manager');
            } else if (jabatan === 'Supervisor') {
                jabatanElement.classList.add('position-supervisor');
            } else {
                jabatanElement.classList.add('position-staff');
            }
            
            // Set kelas untuk status
            var statusElement = document.getElementById('detailStatus');
            statusElement.className = 'badge-status';
            if (status === 'Aktif') {
                statusElement.classList.add('status-active');
            } else {
                statusElement.classList.add('status-inactive');
            }
        }

        // Fungsi untuk validasi form tambah karyawan
        document.getElementById('employeeForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validasi sederhana
            var nama = document.getElementById('nama').value;
            var email = document.getElementById('email').value;
            var telepon = document.getElementById('telepon').value;
            var nip = document.getElementById('nip').value;
            
            if (nama && email && telepon && nip) {
                alert('Data karyawan berhasil disimpan!');
                $('#addEmployeeModal').modal('hide');
                document.getElementById('employeeForm').reset();
            } else {
                alert('Harap isi semua field yang wajib diisi!');
            }
        });

        // Filter dan pencarian
        document.getElementById('searchEmployee').addEventListener('keyup', function() {
            var searchValue = this.value.toLowerCase();
            var rows = document.querySelectorAll('.data-table tbody tr');
            
            rows.forEach(function(row) {
                var rowText = row.textContent.toLowerCase();
                if (rowText.indexOf(searchValue) > -1) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        // Filter departemen
        document.getElementById('filterDepartemen').addEventListener('change', function() {
            filterTable();
        });

        // Filter jabatan
        document.getElementById('filterJabatan').addEventListener('change', function() {
            filterTable();
        });

        function filterTable() {
            var departemen = document.getElementById('filterDepartemen').value;
            var jabatan = document.getElementById('filterJabatan').value;
            var rows = document.querySelectorAll('.data-table tbody tr');
            
            rows.forEach(function(row) {
                var departemenCell = row.cells[4].textContent;
                var jabatanCell = row.cells[3].textContent;
                
                var showRow = true;
                
                if (departemen && departemenCell !== departemen) {
                    showRow = false;
                }
                
                if (jabatan && !jabatanCell.includes(jabatan)) {
                    showRow = false;
                }
                
                row.style.display = showRow ? '' : 'none';
            });
        }
    </script>
</body>
</html>
<?php include "footer.php"; ?>