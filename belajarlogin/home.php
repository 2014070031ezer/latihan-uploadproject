<?php
session_start();

// Cek apakah user sudah login
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];
$nama_lengkap = $_SESSION['nama_lengkap'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Siswa Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        body {
            background-color: #f8f9fa;
        }
        .hero {
            background: linear-gradient(135deg, #007bff, #00b4d8);
            color: white;
            padding: 80px 0;
        }
        footer {
            margin-top: 50px;
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Portal Siswa Baru</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link active" href="#">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Profil Sekolah</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Kegiatan</a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section class="hero text-center">
        <div class="container">
            <h1 class="display-5 fw-bold">Selamat Datang, <?= htmlspecialchars($nama_lengkap); ?>!</h1>
            <p class="lead">Kamu telah berhasil login ke Portal Siswa Baru 🎓</p>
            <a href="#" class="btn btn-light btn-lg mt-3">Lihat Informasi Terbaru</a>
        </div>
    </section>

    <!-- CONTENT SECTION -->
    <div class="container my-5">
        <div class="row g-4">
            <!-- Card 1 -->
            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body text-center">
                        <h5 class="card-title text-primary">Profil Kamu</h5>
                        <p class="card-text">
                            <strong>Nama:</strong> <?= htmlspecialchars($nama_lengkap); ?><br>
                            <strong>Username:</strong> <?= htmlspecialchars($username); ?>
                        </p>
                        <a href="#" class="btn btn-outline-primary btn-sm">Lihat Profil</a>
                    </div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body text-center">
                        <h5 class="card-title text-success">Jadwal Orientasi</h5>
                        <p class="card-text">Cek jadwal kegiatan orientasi dan perkenalan siswa baru.</p>
                        <a href="#" class="btn btn-outline-success btn-sm">Lihat Jadwal</a>
                    </div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body text-center">
                        <h5 class="card-title text-danger">Pengumuman</h5>
                        <p class="card-text">Temukan informasi penting seputar penerimaan siswa baru.</p>
                        <a href="#" class="btn btn-outline-danger btn-sm">Lihat Pengumuman</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ALERT -->
    <div class="container">
        <div class="alert alert-info text-center shadow-sm" role="alert">
            <strong>Info:</strong> Pastikan kamu melengkapi data diri dan membaca panduan orientasi dengan seksama.
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="bg-primary text-white text-center py-3">
        <p class="mb-0">&copy; <?= date('Y'); ?> Portal Siswa Baru | Dibuat dengan ❤️ oleh Tim Sekolah</p>
    </footer>

</body>
</html>
