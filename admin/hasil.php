<?php
session_start();
include '../config/koneksi.php';

/* ===============================
   AMBIL DATA KRITERIA
================================ */
$kriteria = [];
$qk = mysqli_query($conn,"SELECT * FROM kriteria");
while($k = mysqli_fetch_assoc($qk)){
    $kriteria[$k['id']] = $k;
}

/* ===============================
   AMBIL DATA PEGAWAI (NON KEPSEK)
================================ */
$pegawai = [];
$qp = mysqli_query($conn,"
    SELECT * FROM pegawai 
    WHERE jabatan <> 'Kepala Sekolah'
");
while($p = mysqli_fetch_assoc($qp)){
    $pegawai[$p['id']] = $p;
}

/* ===============================
   AMBIL DATA PENILAIAN
================================ */
$nilai = [];
$qn = mysqli_query($conn,"SELECT * FROM penilaian");
while($n = mysqli_fetch_assoc($qn)){
    $nilai[$n['pegawai_id']][$n['kriteria_id']] = $n['nilai'];
}

/* ===============================
   NORMALISASI ARAS
================================ */
$normal = [];
foreach($kriteria as $kid => $k){
    $total = 0;

    foreach($pegawai as $pid => $p){
        $v = $nilai[$pid][$kid] ?? 0;
        if($k['tipe']=='cost' && $v>0){
            $v = 1/$v;
        }
        $total += $v;
    }

    foreach($pegawai as $pid => $p){
        $v = $nilai[$pid][$kid] ?? 0;
        if($k['tipe']=='cost' && $v>0){
            $v = 1/$v;
        }
        $normal[$pid][$kid] = ($total>0)? $v/$total : 0;
    }
}

/* ===============================
   HITUNG NILAI AKHIR
================================ */
mysqli_query($conn,"TRUNCATE TABLE hasil");

foreach($pegawai as $pid => $p){
    $nilai_akhir = 0;
    foreach($kriteria as $kid => $k){
        $nilai_akhir += $normal[$pid][$kid] * $k['bobot'];
    }
    mysqli_query($conn,"
        INSERT INTO hasil (pegawai_id, nilai_akhir)
        VALUES ('$pid','$nilai_akhir')
    ");
}

/* ===============================
   RANKING
================================ */
$rank = 1;
$r = mysqli_query($conn,"SELECT * FROM hasil ORDER BY nilai_akhir DESC");
while($d = mysqli_fetch_assoc($r)){
    mysqli_query($conn,"
        UPDATE hasil SET ranking='$rank'
        WHERE id='$d[id]'
    ");
    $rank++;
}

/* ===============================
   FILTER JABATAN & SORTING
================================ */
$where = "";
$jabatan_filter = "";
$sort_by = "hasil.ranking"; // default
$sort_param = isset($_GET['sort']) ? $_GET['sort'] : 'ranking';

if(isset($_GET['jabatan']) && $_GET['jabatan']!=""){
    $jabatan_filter = $_GET['jabatan'];
    $where = "AND pegawai.jabatan='$jabatan_filter'";
}

if($sort_param == 'nama_asc'){
    $sort_by = "pegawai.nama ASC";
} elseif($sort_param == 'nama_desc'){
    $sort_by = "pegawai.nama DESC";
} else {
    $sort_by = "hasil.ranking ASC";
}

$qhasil = mysqli_query($conn,"
    SELECT pegawai.nama, pegawai.jabatan, hasil.nilai_akhir, hasil.ranking
    FROM hasil
    JOIN pegawai ON hasil.pegawai_id = pegawai.id
    WHERE pegawai.jabatan <> 'Kepala Sekolah' $where
    ORDER BY $sort_by
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pegawai Terbaik - ARAS SLB</title>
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
            padding: 30px;
            text-align: center;
        }
        .header-section h2 {
            margin: 0;
            font-weight: bold;
        }
        .header-section p {
            margin: 10px 0 0 0;
            opacity: 0.9;
        }
        .filter-section {
            padding: 25px 30px;
            background: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
        }
        .content-section {
            padding: 30px;
        }
        .table-responsive {
            border-radius: 10px;
            overflow: hidden;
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
        .badge-rank {
            width: 45px;
            height: 45px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-weight: bold;
            font-size: 1.1rem;
        }
        .rank-1 {
            background: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(253, 160, 133, 0.4);
        }
        .rank-2 {
            background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
            color: #333;
        }
        .rank-3 {
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
            color: #333;
        }
        .rank-other {
            background: #e9ecef;
            color: #495057;
        }
        .badge-jabatan {
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .nilai-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 10px 20px;
            border-radius: 10px;
            display: inline-block;
            font-weight: bold;
        }
        .btn-custom {
            padding: 10px 25px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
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
        .action-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }
        .pdf-info {
            background: #f8f9fa;
            padding: 20px;
            margin: 20px 30px;
            border-radius: 10px;
            border: 2px solid #dee2e6;
        }
        .pdf-info p {
            margin: 8px 0;
            font-size: 14px;
        }
        @media print {
            body {
                background: white !important;
                padding: 0 !important;
            }
            .filter-section, .action-buttons, .mt-4 {
                display: none !important;
            }
            .main-card {
                box-shadow: none !important;
                border-radius: 0 !important;
            }
            .table tbody tr:hover {
                transform: none !important;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="main-card">
        <!-- Header -->
        <div class="header-section">
            <i class="bi bi-trophy-fill" style="font-size: 3rem; margin-bottom: 15px;"></i>
            <h2>Hasil Pemilihan Pegawai Terbaik</h2>
            <p>SLB NEGERI CIHAURBEUTI</p>
        </div>

        <!-- PDF Info (hidden by default, shown when printing) -->
        <div class="pdf-info" id="pdfInfo" style="display: none;">
            <p><strong>Tanggal Cetak:</strong> <span id="printDate"></span></p>
            <p><strong>Filter Jabatan:</strong> <span id="printFilter"></span></p>
            <p><strong>Urutan:</strong> <span id="printSort"></span></p>
        </div>

        <!-- Filter Section -->
        <div class="filter-section">
            <form method="get" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-bold">
                        <i class="bi bi-funnel-fill"></i> Filter Jabatan
                    </label>
                    <select name="jabatan" id="jabatanSelect" class="form-select">
                        <option value="">-- Semua Jabatan --</option>
                        <option value="Guru" <?= ($jabatan_filter=='Guru')?'selected':'' ?>>Guru</option>
                        <option value="Tata Usaha" <?= ($jabatan_filter=='Tata Usaha')?'selected':'' ?>>Tata Usaha</option>
                        <option value="Tenaga Kebersihan" <?= ($jabatan_filter=='Tenaga Kebersihan')?'selected':'' ?>>Tenaga Kebersihan</option>
                        <option value="Tenaga Keamanan" <?= ($jabatan_filter=='Tenaga Keamanan')?'selected':'' ?>>Tenaga Keamanan</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">
                        <i class="bi bi-sort-alpha-down"></i> Urutkan Berdasarkan
                    </label>
                    <select name="sort" id="sortSelect" class="form-select">
                        <option value="ranking" <?= ($sort_param=='ranking')?'selected':'' ?>>Ranking (Terbaik)</option>
                        <option value="nama_asc" <?= ($sort_param=='nama_asc')?'selected':'' ?>>Nama (A-Z)</option>
                        <option value="nama_desc" <?= ($sort_param=='nama_desc')?'selected':'' ?>>Nama (Z-A)</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary btn-custom w-100">
                        <i class="bi bi-search"></i> Terapkan Filter
                    </button>
                </div>
            </form>
        </div>

        <!-- Content Section -->
        <div class="content-section">
            <!-- Action Buttons -->
            <div class="action-buttons">
                <button onclick="cetakLaporan()" class="btn btn-success btn-custom">
                    <i class="bi bi-printer-fill"></i> Cetak Laporan
                </button>
            </div>

            <?php if(mysqli_num_rows($qhasil) > 0) { ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="100" class="text-center">Ranking</th>
                            <th>Nama Pegawai</th>
                            <th>Jabatan</th>
                            <th class="text-center">Nilai Akhir</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 0;
                        while($d = mysqli_fetch_assoc($qhasil)) { 
                            $no++;
                            // Tentukan class badge ranking
                            $rank_class = 'rank-other';
                            if($d['ranking'] == 1) $rank_class = 'rank-1';
                            elseif($d['ranking'] == 2) $rank_class = 'rank-2';
                            elseif($d['ranking'] == 3) $rank_class = 'rank-3';
                            
                            // Tentukan warna badge jabatan
                            $jabatan_color = 'bg-secondary';
                            if($d['jabatan'] == 'Guru') $jabatan_color = 'bg-primary';
                            elseif($d['jabatan'] == 'Tata Usaha') $jabatan_color = 'bg-success';
                            elseif($d['jabatan'] == 'Tenaga Kebersihan') $jabatan_color = 'bg-info';
                            elseif($d['jabatan'] == 'Tenaga Keamanan') $jabatan_color = 'bg-warning text-dark';
                        ?>
                        <tr>
                            <td class="text-center">
                                <div class="badge-rank <?= $rank_class ?>">
                                    <?php if($d['ranking'] <= 3) { ?>
                                        <i class="bi bi-trophy-fill"></i>
                                    <?php } else { ?>
                                        <?= $d['ranking'] ?>
                                    <?php } ?>
                                </div>
                            </td>
                            <td>
                                <strong><?= $d['nama'] ?></strong>
                            </td>
                            <td>
                                <span class="badge badge-jabatan <?= $jabatan_color ?>">
                                    <?= $d['jabatan'] ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="nilai-box">
                                    <?= number_format($d['nilai_akhir'], 4) ?>
                                </span>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            <?php } else { ?>
            <div class="no-data">
                <i class="bi bi-inbox"></i>
                <h5>Data Tidak Ditemukan</h5>
                <p class="text-muted">Tidak ada data pegawai untuk jabatan yang dipilih.</p>
            </div>
            <?php } ?>

            <!-- Button Kembali -->
            <div class="mt-4 text-center">
                <a href="dashboard.php" class="btn btn-secondary btn-custom">
                    <i class="bi bi-arrow-left-circle"></i> Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
function cetakLaporan() {
    // Tampilkan info PDF
    const pdfInfo = document.getElementById('pdfInfo');
    const printDate = document.getElementById('printDate');
    const printFilter = document.getElementById('printFilter');
    const printSort = document.getElementById('printSort');
    
    // Set tanggal
    const now = new Date();
    printDate.textContent = now.toLocaleString('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    }) + ' WIB';
    
    // Set filter
    const jabatanSelect = document.getElementById('jabatanSelect');
    printFilter.textContent = jabatanSelect.options[jabatanSelect.selectedIndex].text;
    
    // Set sorting
    const sortSelect = document.getElementById('sortSelect');
    printSort.textContent = sortSelect.options[sortSelect.selectedIndex].text;
    
    pdfInfo.style.display = 'block';
    
    // Print
    window.print();
    
    // Sembunyikan lagi setelah print
    setTimeout(() => {
        pdfInfo.style.display = 'none';
    }, 100);
}
</script>

</body>
</html>