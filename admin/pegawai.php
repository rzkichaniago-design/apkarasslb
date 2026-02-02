<?php
session_start();
include '../config/koneksi.php';

// Proses Simpan
if(isset($_POST['simpan'])){
    mysqli_query($conn,"INSERT INTO pegawai VALUES(
        NULL,
        '$_POST[nip]',
        '$_POST[nama]',
        '$_POST[jabatan]'
    )");
    echo "<script>alert('Data pegawai berhasil ditambahkan!'); window.location='pegawai.php';</script>";
}

// Proses Hapus
if(isset($_GET['hapus'])){
    mysqli_query($conn,"DELETE FROM pegawai WHERE id='$_GET[hapus]'");
    echo "<script>alert('Data pegawai berhasil dihapus!'); window.location='pegawai.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pegawai - ARAS SLB</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 30px 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .main-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        .header-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px 30px;
        }
        .header-section h3 {
            margin: 0;
            font-weight: bold;
        }
        .form-section {
            padding: 30px;
            background: #f8f9fa;
            border-bottom: 3px solid #dee2e6;
        }
        .form-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .table-section {
            padding: 30px;
        }
        .table {
            margin-bottom: 0;
        }
        .table thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .table thead th {
            border: none;
            padding: 15px;
            font-weight: 600;
        }
        .table tbody tr {
            transition: all 0.3s;
        }
        .table tbody tr:hover {
            background: #f8f9fa;
            transform: scale(1.01);
        }
        .table tbody td {
            padding: 15px;
            vertical-align: middle;
        }
        .badge-jabatan {
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
        }
        .btn-custom {
            padding: 10px 25px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .form-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 8px;
        }
        .form-control, .form-select {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            padding: 12px 15px;
        }
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .no-data {
            text-align: center;
            padding: 50px;
            color: #6c757d;
        }
        .no-data i {
            font-size: 4rem;
            margin-bottom: 20px;
            opacity: 0.5;
        }
        .stats-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 20px;
        }
        .stats-box h4 {
            margin: 0;
            font-size: 2rem;
            font-weight: bold;
        }
        .stats-box small {
            opacity: 0.9;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="main-card">
        <!-- Header -->
        <div class="header-section d-flex justify-content-between align-items-center">
            <div>
                <h3><i class="bi bi-people-fill"></i> Data Pegawai</h3>
                <small>Kelola data pegawai SLB</small>
            </div>
            <a href="dashboard.php" class="btn btn-light btn-custom">
                <i class="bi bi-house-door"></i> Dashboard
            </a>
        </div>

        <!-- Form Section -->
        <div class="form-section">
            <div class="form-card">
                <h5 class="mb-4"><i class="bi bi-person-plus"></i> Tambah Pegawai Baru</h5>
                <form method="post">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">
                                <i class="bi bi-hash"></i> NIP
                            </label>
                            <input type="text" name="nip" class="form-control" placeholder="Contoh: 197001011990031001" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">
                                <i class="bi bi-person"></i> Nama Lengkap
                            </label>
                            <input type="text" name="nama" class="form-control" placeholder="Nama lengkap pegawai" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">
                                <i class="bi bi-briefcase"></i> Jabatan
                            </label>
                            <select name="jabatan" class="form-select" required>
                                <option value="">-- Pilih Jabatan --</option>
                                <option value="Kepala Sekolah">Kepala Sekolah</option>
                                <option value="Guru">Guru</option>
                                <option value="Tata Usaha">Tata Usaha</option>
                                <option value="Tenaga Kebersihan">Tenaga Kebersihan</option>
                                <option value="Tenaga Keamanan">Tenaga Keamanan</option>
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" name="simpan" class="btn btn-primary btn-custom w-100">
                                <i class="bi bi-save"></i> Simpan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Table Section -->
        <div class="table-section">
            <?php
            $q = mysqli_query($conn,"SELECT * FROM pegawai");
            $total = mysqli_num_rows($q);
            
            if($total > 0) {
                // Hitung jumlah per jabatan
                $q_stats = mysqli_query($conn,"SELECT * FROM pegawai");
                $stats = [];
                while($s = mysqli_fetch_array($q_stats)){
                    if(!isset($stats[$s['jabatan']])) $stats[$s['jabatan']] = 0;
                    $stats[$s['jabatan']]++;
                }
            ?>

            <!-- Statistics -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="stats-box">
                        <small><i class="bi bi-people"></i> Total Pegawai</small>
                        <h4><?= $total ?></h4>
                    </div>
                </div>
                <?php if(isset($stats['Guru'])) { ?>
                <div class="col-md-3">
                    <div class="stats-box" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                        <small><i class="bi bi-book"></i> Guru</small>
                        <h4><?= $stats['Guru'] ?></h4>
                    </div>
                </div>
                <?php } ?>
                <?php if(isset($stats['Tata Usaha'])) { ?>
                <div class="col-md-3">
                    <div class="stats-box" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                        <small><i class="bi bi-file-earmark-text"></i> Tata Usaha</small>
                        <h4><?= $stats['Tata Usaha'] ?></h4>
                    </div>
                </div>
                <?php } ?>
                <?php if(isset($stats['Kepala Sekolah'])) { ?>
                <div class="col-md-3">
                    <div class="stats-box" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                        <small><i class="bi bi-star"></i> Kepala Sekolah</small>
                        <h4><?= $stats['Kepala Sekolah'] ?></h4>
                    </div>
                </div>
                <?php } ?>
            </div>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="80" class="text-center">No</th>
                            <th width="200">NIP</th>
                            <th>Nama Pegawai</th>
                            <th width="200" class="text-center">Jabatan</th>
                            <th width="150" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        mysqli_data_seek($q, 0); // Reset pointer
                        while($d = mysqli_fetch_array($q)){
                            // Tentukan warna badge jabatan
                            $jabatan_color = 'bg-secondary';
                            $jabatan_icon = 'person';
                            if($d['jabatan'] == 'Kepala Sekolah') {
                                $jabatan_color = 'bg-danger';
                                $jabatan_icon = 'star-fill';
                            }
                            elseif($d['jabatan'] == 'Guru') {
                                $jabatan_color = 'bg-primary';
                                $jabatan_icon = 'book';
                            }
                            elseif($d['jabatan'] == 'Tata Usaha') {
                                $jabatan_color = 'bg-success';
                                $jabatan_icon = 'file-earmark-text';
                            }
                            elseif($d['jabatan'] == 'Tenaga Kebersihan') {
                                $jabatan_color = 'bg-info';
                                $jabatan_icon = 'droplet';
                            }
                            elseif($d['jabatan'] == 'Tenaga Keamanan') {
                                $jabatan_color = 'bg-warning text-dark';
                                $jabatan_icon = 'shield-check';
                            }
                        ?>
                        <tr>
                            <td class="text-center">
                                <span class="badge bg-secondary rounded-circle" style="width: 35px; height: 35px; display: inline-flex; align-items: center; justify-content: center;">
                                    <?= $no++ ?>
                                </span>
                            </td>
                            <td>
                                <code style="font-size: 0.95rem; color: #667eea;"><?= $d['nip'] ?></code>
                            </td>
                            <td>
                                <strong><?= $d['nama'] ?></strong>
                            </td>
                            <td class="text-center">
                                <span class="badge badge-jabatan <?= $jabatan_color ?>">
                                    <i class="bi bi-<?= $jabatan_icon ?>"></i> <?= $d['jabatan'] ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="?hapus=<?= $d['id'] ?>" 
                                   class="btn btn-danger btn-sm" 
                                   onclick="return confirm('Yakin ingin menghapus pegawai <?= $d['nama'] ?>?')">
                                    <i class="bi bi-trash"></i> Hapus
                                </a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            <?php } else { ?>
            <div class="no-data">
                <i class="bi bi-person-x"></i>
                <h5>Belum Ada Data Pegawai</h5>
                <p class="text-muted">Silakan tambahkan data pegawai menggunakan form di atas.</p>
            </div>
            <?php } ?>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>