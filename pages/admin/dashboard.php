<?php
include '../../includes/functions.php';
requireAdmin();
include '../../config/database.php';

// Hitung jumlah data
$total_mahasiswa = $pdo->query("SELECT COUNT(*) FROM mahasiswa")->fetchColumn();
$total_matkul = $pdo->query("SELECT COUNT(*) FROM mata_kuliah")->fetchColumn();
$total_nilai = $pdo->query("SELECT COUNT(*) FROM nilai")->fetchColumn();

// Statistik jurusan mahasiswa
$jurusan_mahasiswa = $pdo->query("
    SELECT jurusan, COUNT(*) as total 
    FROM mahasiswa 
    GROUP BY jurusan
")->fetchAll();

// Statistik jurusan mata kuliah
$jurusan_matkul = $pdo->query("
    SELECT jurusan, COUNT(*) as total 
    FROM mata_kuliah 
    GROUP BY jurusan
")->fetchAll();

// Mata kuliah terbaru
$matkul_terbaru = $pdo->query("
    SELECT * FROM mata_kuliah 
    ORDER BY id DESC 
    LIMIT 5
")->fetchAll();
?>

<?php include '../../includes/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <nav class="col-md-3 col-lg-2 d-md-block bg-light sidebar">
            <div class="position-sticky pt-3">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="dashboard.php">
                            Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="mahasiswa.php">
                            Data Mahasiswa
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="nilai.php">
                            Data Nilai
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="matakuliah.php">
                            Data Mata Kuliah
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Dashboard Admin</h1>
            </div>

            <!-- Statistik Utama -->
            <div class="row">
                <div class="col-md-4">
                    <div class="card text-white bg-primary mb-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h5 class="card-title">Total Mahasiswa</h5>
                                    <h2 class="card-text"><?= $total_mahasiswa ?></h2>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-users fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-white bg-success mb-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h5 class="card-title">Total Mata Kuliah</h5>
                                    <h2 class="card-text"><?= $total_matkul ?></h2>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-book fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-white bg-warning mb-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h5 class="card-title">Total Nilai</h5>
                                    <h2 class="card-text"><?= $total_nilai ?></h2>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-chart-bar fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Statistik Jurusan Mahasiswa -->
                <div class="col-12">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Distribusi Mahasiswa per Jurusan</h5>
                        </div>
                        <div class="card-body">
                            <?php foreach ($jurusan_mahasiswa as $jurusan): ?>
                                <div class="mb-2">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span><?= $jurusan['jurusan'] ?></span>
                                        <span class="badge bg-primary"><?= $jurusan['total'] ?> mahasiswa</span>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar" style="width: <?= ($jurusan['total'] / $total_mahasiswa) * 100 ?>%"></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Statistik Jurusan Mata Kuliah -->
                <div class="col-12">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Distribusi Mata Kuliah per Jurusan</h5>
                        </div>
                        <div class="card-body">
                            <?php foreach ($jurusan_matkul as $jurusan): ?>
                                <div class="mb-2">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span><?= $jurusan['jurusan'] ?></span>
                                        <span class="badge bg-success"><?= $jurusan['total'] ?> MK</span>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar bg-success" style="width: <?= ($jurusan['total'] / $total_matkul) * 100 ?>%"></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mata Kuliah Terbaru -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Mata Kuliah Terbaru</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama</th>
                                    <th>SKS</th>
                                    <th>Semester</th>
                                    <th>Jurusan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($matkul_terbaru as $mk): ?>
                                    <tr>
                                        <td><?= $mk['kode'] ?></td>
                                        <td><?= $mk['nama'] ?></td>
                                        <td><?= $mk['sks'] ?></td>
                                        <td>Semester <?= $mk['semester'] ?></td>
                                        <td><?= $mk['jurusan'] ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<style>
    .sidebar {
        background-color: #f8f9fa;
        border-right: 1px solid #dee2e6;
    }

    .sidebar .nav-link {
        color: #495057;
        padding: 10px 15px;
        border-radius: 5px;
        margin-bottom: 5px;
    }

    .sidebar .nav-link.active,
    .sidebar .nav-link:hover {
        background-color: #007bff;
        color: white;
    }

    .table th {
        border-top: none;
    }
</style>

<?php include '../../includes/footer.php'; ?>