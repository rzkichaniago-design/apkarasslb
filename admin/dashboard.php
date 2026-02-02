<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: ../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard ARAS SLB</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .sidebar {
            background: white;
            min-height: 100vh;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        .sidebar .nav-link {
            color: #333;
            padding: 15px 20px;
            border-radius: 10px;
            margin: 5px 10px;
            transition: all 0.3s;
        }
        .sidebar .nav-link:hover {
            background: #667eea;
            color: white;
            transform: translateX(5px);
        }
        .sidebar .nav-link.active {
            background: #667eea;
            color: white;
        }
        .sidebar .nav-link i {
            margin-right: 10px;
            font-size: 1.2rem;
        }
        .main-content {
            padding: 30px;
        }
        .welcome-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .stats-card:hover {
            transform: translateY(-5px);
        }
        .stats-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: white;
        }
        .brand-area {
            padding: 25px 20px;
            border-bottom: 1px solid #eee;
        }
        .user-info {
            padding: 20px;
            border-bottom: 1px solid #eee;
            margin-bottom: 10px;
        }
        .user-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: #667eea;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0 sidebar">
                <div class="brand-area text-center">
                    <h4 class="fw-bold text-primary mb-0">SIKAP-SLB</h4>
                    <small class="text-muted">Sistem Penilaian Kinerja Pegawai</small>
                </div>

                <div class="user-info d-flex align-items-center">
                    <div class="user-avatar me-3">
                        <?php echo strtoupper(substr($_SESSION['user'], 0, 1)); ?>
                    </div>
                    <div>
                        <div class="fw-bold"><?php echo $_SESSION['user']; ?></div>
                        <small class="text-muted">Administrator</small>
                    </div>
                </div>

                <nav class="nav flex-column py-3">
                    <a class="nav-link active" href="dashboard.php">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                    <a class="nav-link" href="pegawai.php">
                        <i class="bi bi-people-fill"></i> Data Pegawai
                    </a>
                    <a class="nav-link" href="kriteria.php">
                        <i class="bi bi-list-check"></i> Data Kriteria
                    </a>
                    <a class="nav-link" href="penilaian.php">
                        <i class="bi bi-pencil-square"></i> Penilaian
                    </a>
                    <a class="nav-link" href="hasil.php">
                        <i class="bi bi-trophy-fill"></i> Hasil
                    </a>
                    <hr>
                    <a class="nav-link text-danger" href="logout.php" onclick="return confirm('Yakin ingin logout?')">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 main-content">
                <div class="welcome-card">
                    <h2 class="mb-2">Selamat Datang, <?php echo $_SESSION['user']; ?>! 👋</h2>
                    <p class="text-muted mb-0">Dashboard Sistem Penilaian Kinerja Pegawai Terbaik SLB Negeri Cihaurbeuti</p>
                </div>

                <!-- Stats Cards -->
                <div class="row g-4">
                    <div class="col-md-6 col-xl-3">
                        <div class="stats-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1">Total Pegawai</p>
                                    <h3 class="fw-bold mb-0">24</h3>
                                </div>
                                <div class="stats-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                    <i class="bi bi-people-fill"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-xl-3">
                        <div class="stats-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1">Kriteria</p>
                                    <h3 class="fw-bold mb-0">8</h3>
                                </div>
                                <div class="stats-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                                    <i class="bi bi-list-check"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-xl-3">
                        <div class="stats-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1">Penilaian</p>
                                    <h3 class="fw-bold mb-0">156</h3>
                                </div>
                                <div class="stats-icon" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                                    <i class="bi bi-pencil-square"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-xl-3">
                        <div class="stats-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1">Hasil</p>
                                    <h3 class="fw-bold mb-0">18</h3>
                                </div>
                                <div class="stats-icon" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                                    <i class="bi bi-trophy-fill"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="stats-card">
                            <h5 class="mb-3 fw-bold">Menu Cepat</h5>
                            <div class="row g-3">
                                <div class="col-md-6 col-lg-3">
                                    <a href="pegawai.php" class="btn btn-outline-primary w-100 py-3">
                                        <i class="bi bi-people-fill d-block fs-3 mb-2"></i>
                                        Kelola Pegawai
                                    </a>
                                </div>
                                <div class="col-md-6 col-lg-3">
                                    <a href="kriteria.php" class="btn btn-outline-success w-100 py-3">
                                        <i class="bi bi-list-check d-block fs-3 mb-2"></i>
                                        Kelola Kriteria
                                    </a>
                                </div>
                                <div class="col-md-6 col-lg-3">
                                    <a href="penilaian.php" class="btn btn-outline-info w-100 py-3">
                                        <i class="bi bi-pencil-square d-block fs-3 mb-2"></i>
                                        Input Penilaian
                                    </a>
                                </div>
                                <div class="col-md-6 col-lg-3">
                                    <a href="hasil.php" class="btn btn-outline-warning w-100 py-3">
                                        <i class="bi bi-trophy-fill d-block fs-3 mb-2"></i>
                                        Lihat Hasil
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>