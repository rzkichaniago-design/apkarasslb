<?php
session_start();
include '../config/koneksi.php';

// Proses Simpan - Input semua kriteria sekaligus
if(isset($_POST['simpan'])){
    $pegawai_id = $_POST['pegawai'];
    
    // Hapus nilai lama pegawai ini (jika ada)
    mysqli_query($conn, "DELETE FROM penilaian WHERE pegawai_id='$pegawai_id'");
    
    // Ambil semua kriteria
    $kriteria_query = mysqli_query($conn, "SELECT id FROM kriteria");
    $success = true;
    
    while($k = mysqli_fetch_array($kriteria_query)){
        $kriteria_id = $k['id'];
        $nilai = $_POST['nilai_'.$kriteria_id];
        
        // Insert nilai untuk setiap kriteria
        $insert = mysqli_query($conn, "INSERT INTO penilaian VALUES(
            NULL,
            '$pegawai_id',
            '$kriteria_id',
            '$nilai'
        )");
        
        if(!$insert) $success = false;
    }
    
    if($success){
        echo "<script>alert('Data penilaian berhasil disimpan!'); window.location='penilaian.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data!'); window.location='penilaian.php';</script>";
    }
}

// Proses Hapus - Hapus semua nilai pegawai
if(isset($_GET['hapus'])){
    mysqli_query($conn, "DELETE FROM penilaian WHERE pegawai_id='$_GET[hapus]'");
    echo "<script>alert('Data penilaian pegawai berhasil dihapus!'); window.location='penilaian.php';</script>";
}

// Proses Edit - Load data pegawai untuk diedit
$edit_mode = false;
$edit_pegawai = null;
$edit_data = [];

if(isset($_GET['edit'])){
    $edit_mode = true;
    $pegawai_id = $_GET['edit'];
    
    // Get pegawai info
    $pegawai_query = mysqli_query($conn, "SELECT * FROM pegawai WHERE id='$pegawai_id'");
    $edit_pegawai = mysqli_fetch_array($pegawai_query);
    
    // Get existing nilai
    $nilai_query = mysqli_query($conn, "SELECT kriteria_id, nilai FROM penilaian WHERE pegawai_id='$pegawai_id'");
    while($n = mysqli_fetch_array($nilai_query)){
        $edit_data[$n['kriteria_id']] = $n['nilai'];
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penilaian Pegawai - ARAS SLB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
        .form-section {
            padding: 30px;
            background: #f8f9fa;
        }
        .form-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .kriteria-item {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 15px;
            border-left: 4px solid #667eea;
            transition: all 0.3s;
        }
        .kriteria-item:hover {
            background: #e9ecef;
            transform: translateX(5px);
        }
        .table-section {
            padding: 30px;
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
        .pegawai-card {
            background: white;
            border: 2px solid #e9ecef;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            transition: all 0.3s;
        }
        .pegawai-card:hover {
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border-color: #667eea;
        }
        .pegawai-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e9ecef;
        }
        .nilai-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 10px;
        }
        .nilai-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 12px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        .badge-nilai {
            padding: 5px 12px;
            border-radius: 15px;
            font-weight: 600;
        }
        .btn-custom {
            padding: 10px 25px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .nilai-input {
            max-width: 100px;
        }
        .alert-edit {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="main-card">
        <!-- Header -->
        <div class="header-section d-flex justify-content-between align-items-center">
            <div>
                <h3><i class="bi bi-clipboard-check"></i> Penilaian Kinerja Pegawai</h3>
                <small>Input nilai semua kriteria sekaligus untuk setiap pegawai</small>
            </div>
            <a href="dashboard.php" class="btn btn-light btn-custom">
                <i class="bi bi-house-door"></i> Dashboard
            </a>
        </div>

        <!-- Form Section -->
        <div class="form-section">
            <div class="form-card">
                <?php if($edit_mode): ?>
                <div class="alert-edit">
                    <i class="bi bi-pencil-square"></i> 
                    <strong>Mode Edit:</strong> Anda sedang mengedit nilai untuk <strong><?= $edit_pegawai['nama'] ?></strong>
                    <a href="penilaian.php" class="btn btn-sm btn-secondary float-end">
                        <i class="bi bi-x"></i> Batal
                    </a>
                </div>
                <?php endif; ?>
                
                <h5 class="mb-4">
                    <i class="bi bi-plus-circle"></i> 
                    <?= $edit_mode ? 'Edit Penilaian Pegawai' : 'Input Penilaian Baru' ?>
                </h5>
                
                <form method="post">
                    <!-- Pilih Pegawai -->
                    <div class="mb-4">
                        <label class="form-label">
                            <i class="bi bi-person"></i> Pilih Pegawai
                        </label>
                        <select name="pegawai" class="form-select" required <?= $edit_mode ? 'disabled' : '' ?>>
                            <option value="">-- Pilih Pegawai --</option>
                            <?php
                            $p = mysqli_query($conn, "SELECT * FROM pegawai WHERE jabatan <> 'Kepala Sekolah' ORDER BY nama");
                            while($d = mysqli_fetch_array($p)){
                                $selected = ($edit_mode && $d['id'] == $edit_pegawai['id']) ? 'selected' : '';
                                echo "<option value='$d[id]' $selected>$d[nama] - $d[jabatan]</option>";
                            }
                            ?>
                        </select>
                        <?php if($edit_mode): ?>
                        <input type="hidden" name="pegawai" value="<?= $edit_pegawai['id'] ?>">
                        <?php endif; ?>
                    </div>

                    <!-- Input Nilai Semua Kriteria -->
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-star"></i> Input Nilai untuk Semua Kriteria (0-5)
                        </label>
                    </div>

                    <div id="kriteria-container">
                        <?php
                        $k = mysqli_query($conn, "SELECT * FROM kriteria ORDER BY nama_kriteria");
                        while($d = mysqli_fetch_array($k)){
                            $existing_nilai = isset($edit_data[$d['id']]) ? $edit_data[$d['id']] : '';
                        ?>
                        <div class="kriteria-item">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <strong><?= $d['nama_kriteria'] ?></strong>
                                </div>
                                <div class="col-md-4">
                                    <input type="number" 
                                           name="nilai_<?= $d['id'] ?>" 
                                           class="form-control nilai-input" 
                                           min="0" 
                                           max="5" 
                                           step="0.01" 
                                           placeholder="0.00"
                                           value="<?= $existing_nilai ?>"
                                           required>
                                </div>
                            </div>
                        </div>
                        <?php } ?>
                    </div>

                    <div class="text-end mt-4">
                        <?php if($edit_mode): ?>
                        <a href="penilaian.php" class="btn btn-secondary btn-custom me-2">
                            <i class="bi bi-x"></i> Batal
                        </a>
                        <?php endif; ?>
                        <button type="submit" name="simpan" class="btn btn-primary btn-custom">
                            <i class="bi bi-save"></i> <?= $edit_mode ? 'Update' : 'Simpan' ?> Penilaian
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Data Penilaian (Grouped by Pegawai) -->
        <div class="table-section">
            <h5 class="mb-4"><i class="bi bi-list-check"></i> Data Penilaian Pegawai</h5>
            
            <?php
            // Get unique pegawai yang sudah dinilai
            $pegawai_query = mysqli_query($conn, "
                SELECT DISTINCT p.id, p.nama, p.jabatan
                FROM pegawai p
                JOIN penilaian pn ON p.id = pn.pegawai_id
                WHERE p.jabatan <> 'Kepala Sekolah'
                ORDER BY p.nama
            ");
            
            if(mysqli_num_rows($pegawai_query) > 0) {
                while($pegawai = mysqli_fetch_array($pegawai_query)){
            ?>
            <div class="pegawai-card">
                <div class="pegawai-header">
                    <div>
                        <h6 class="mb-1">
                            <i class="bi bi-person-badge"></i> 
                            <strong><?= $pegawai['nama'] ?></strong>
                        </h6>
                        <span class="badge bg-info text-dark"><?= $pegawai['jabatan'] ?></span>
                    </div>
                    <div>
                        <a href="?edit=<?= $pegawai['id'] ?>" class="btn btn-warning btn-sm me-2">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <a href="?hapus=<?= $pegawai['id'] ?>" 
                           class="btn btn-danger btn-sm" 
                           onclick="return confirm('Yakin ingin menghapus semua penilaian untuk <?= $pegawai['nama'] ?>?')">
                            <i class="bi bi-trash"></i> Hapus
                        </a>
                    </div>
                </div>
                
                <div class="nilai-grid">
                    <?php
                    // Get nilai untuk pegawai ini
                    $nilai_query = mysqli_query($conn, "
                        SELECT k.nama_kriteria, pn.nilai
                        FROM penilaian pn
                        JOIN kriteria k ON pn.kriteria_id = k.id
                        WHERE pn.pegawai_id = '$pegawai[id]'
                        ORDER BY k.nama_kriteria
                    ");
                    
                    while($nilai = mysqli_fetch_array($nilai_query)){
                        // Tentukan warna badge
                        if($nilai['nilai'] >= 4) {
                            $badge_class = 'bg-success';
                        } elseif($nilai['nilai'] >= 3) {
                            $badge_class = 'bg-primary';
                        } elseif($nilai['nilai'] >= 2) {
                            $badge_class = 'bg-warning text-dark';
                        } else {
                            $badge_class = 'bg-danger';
                        }
                    ?>
                    <div class="nilai-item">
                        <span class="text-muted small"><?= $nilai['nama_kriteria'] ?></span>
                        <span class="badge badge-nilai <?= $badge_class ?>">
                            <i class="bi bi-star-fill"></i> <?= $nilai['nilai'] ?>
                        </span>
                    </div>
                    <?php } ?>
                </div>
                
                <?php
                // Hitung rata-rata
                $avg_query = mysqli_query($conn, "
                    SELECT AVG(nilai) as rata_rata 
                    FROM penilaian 
                    WHERE pegawai_id = '$pegawai[id]'
                ");
                $avg = mysqli_fetch_array($avg_query);
                $rata_rata = round($avg['rata_rata'], 2);
                
                if($rata_rata >= 4) {
                    $avg_class = 'success';
                } elseif($rata_rata >= 3) {
                    $avg_class = 'primary';
                } elseif($rata_rata >= 2) {
                    $avg_class = 'warning';
                } else {
                    $avg_class = 'danger';
                }
                ?>
                
                <div class="mt-3 pt-3 border-top text-end">
                    <strong>Rata-rata Nilai:</strong>
                    <span class="badge bg-<?= $avg_class ?> ms-2" style="font-size: 1rem; padding: 8px 15px;">
                        <i class="bi bi-calculator"></i> <?= $rata_rata ?>
                    </span>
                </div>
            </div>
            <?php 
                }
            } else { 
            ?>
            <div class="text-center py-5">
                <i class="bi bi-inbox" style="font-size: 4rem; opacity: 0.3;"></i>
                <h5 class="mt-3 text-muted">Belum Ada Data Penilaian</h5>
                <p class="text-muted">Silakan input penilaian pegawai menggunakan form di atas.</p>
            </div>
            <?php } ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>