<?php
session_start();
include '../config/koneksi.php';

// Proses Simpan
if(isset($_POST['simpan'])){
    mysqli_query($conn,"INSERT INTO kriteria VALUES(
        NULL,
        '$_POST[nama]',
        '$_POST[bobot]',
        '$_POST[tipe]'
    )");
    echo "<script>alert('Data kriteria berhasil ditambahkan!'); window.location='kriteria.php';</script>";
}

// Proses Hapus
if(isset($_GET['hapus'])){
    mysqli_query($conn,"DELETE FROM kriteria WHERE id='$_GET[hapus]'");
    echo "<script>alert('Data kriteria berhasil dihapus!'); window.location='kriteria.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kriteria - ARAS SLB</title>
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
        .badge-tipe {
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
    </style>
</head>
<body>

<div class="container">
    <div class="main-card">
        <!-- Header -->
        <div class="header-section d-flex justify-content-between align-items-center">
            <div>
                <h3><i class="bi bi-list-check"></i> Data Kriteria Penilaian</h3>
                <small>Kelola kriteria penilaian kinerja pegawai SLB </small>
            </div>
            <a href="dashboard.php" class="btn btn-light btn-custom">
                <i class="bi bi-house-door"></i> Dashboard
            </a>
        </div>

        <!-- Form Section -->
        <div class="form-section">
            <div class="form-card">
                <h5 class="mb-4"><i class="bi bi-plus-circle"></i> Tambah Kriteria Baru</h5>
                <form method="post">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">
                                <i class="bi bi-pencil"></i> Nama Kriteria
                            </label>
                            <input type="text" name="nama" class="form-control" placeholder="Contoh: Kedisiplinan" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">
                                <i class="bi bi-percent"></i> Bobot
                            </label>
                            <input type="number" step="0.01" name="bobot" class="form-control" placeholder="0.00" required>
                            <small class="text-muted">Contoh: 0.25 untuk 25%</small>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">
                                <i class="bi bi-diagram-3"></i> Tipe
                            </label>
                            <select name="tipe" class="form-select" required>
                                <option value="benefit">Benefit (Semakin Tinggi Semakin Baik)</option>
                                <option value="cost">Cost (Semakin Rendah Semakin Baik)</option>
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
            $q = mysqli_query($conn,"SELECT * FROM kriteria");
            if(mysqli_num_rows($q) > 0) {
            ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="80" class="text-center">No</th>
                            <th>Nama Kriteria</th>
                            <th width="150" class="text-center">Bobot</th>
                            <th width="200" class="text-center">Tipe</th>
                            <th width="150" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $total_bobot = 0;
                        while($d = mysqli_fetch_array($q)){
                            $total_bobot += $d['bobot'];
                        ?>
                        <tr>
                            <td class="text-center">
                                <span class="badge bg-secondary rounded-circle" style="width: 35px; height: 35px; display: inline-flex; align-items: center; justify-content: center;">
                                    <?= $no++ ?>
                                </span>
                            </td>
                            <td>
                                <strong><?= $d['nama_kriteria'] ?></strong>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-info text-dark" style="font-size: 1rem; padding: 8px 15px;">
                                    <?= $d['bobot'] ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <?php if($d['tipe'] == 'benefit') { ?>
                                    <span class="badge badge-tipe bg-success">
                                        <i class="bi bi-arrow-up-circle"></i> Benefit
                                    </span>
                                <?php } else { ?>
                                    <span class="badge badge-tipe bg-warning text-dark">
                                        <i class="bi bi-arrow-down-circle"></i> Cost
                                    </span>
                                <?php } ?>
                            </td>
                            <td class="text-center">
                                <a href="?hapus=<?= $d['id'] ?>" 
                                   class="btn btn-danger btn-sm" 
                                   onclick="return confirm('Yakin ingin menghapus kriteria ini?')">
                                    <i class="bi bi-trash"></i> Hapus
                                </a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                    <tfoot>
                        <tr class="table-active">
                            <td colspan="2" class="text-end fw-bold">Total Bobot:</td>
                            <td class="text-center">
                                <span class="badge bg-primary" style="font-size: 1.1rem; padding: 10px 20px;">
                                    <?= number_format($total_bobot, 2) ?>
                                </span>
                            </td>
                            <td colspan="2">
                                <?php if($total_bobot != 1) { ?>
                                    <small class="text-danger">
                                        <i class="bi bi-exclamation-triangle"></i> 
                                        Perhatian: Total bobot harus = 1.00
                                    </small>
                                <?php } else { ?>
                                    <small class="text-success">
                                        <i class="bi bi-check-circle"></i> 
                                        Total bobot sudah sesuai
                                    </small>
                                <?php } ?>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <?php } else { ?>
            <div class="no-data">
                <i class="bi bi-inbox"></i>
                <h5>Belum Ada Data Kriteria</h5>
                <p class="text-muted">Silakan tambahkan kriteria penilaian menggunakan form di atas.</p>
            </div>
            <?php } ?>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>