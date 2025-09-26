<?php
include '../../includes/functions.php';
requireMahasiswa();
include '../../config/database.php';

// Ambil data mahasiswa yang login
$stmt = $pdo->prepare("SELECT * FROM mahasiswa WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$mahasiswa = $stmt->fetch();

// Ambil nilai mahasiswa
$stmt = $pdo->prepare("
    SELECT mk.nama as mata_kuliah, n.nilai, n.semester, n.tahun_akademik 
    FROM nilai n 
    JOIN mata_kuliah mk ON n.mata_kuliah_id = mk.id 
    WHERE n.mahasiswa_id = ?
");
$stmt->execute([$_SESSION['user_id']]);
$nilai = $stmt->fetchAll();
?>

<?php include '../../includes/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar Mahasiswa -->
        <nav class="col-md-3 col-lg-2 d-md-block bg-light sidebar">
            <div class="position-sticky pt-3">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="dashboard.php">
                            Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="nilai.php">
                            Lihat Nilai
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Main content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Dashboard Mahasiswa</h1>
            </div>

            <!-- Info Mahasiswa -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5>Informasi Pribadi</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="30%">NIM</th>
                                    <td><?= $mahasiswa['nim'] ?></td>
                                </tr>
                                <tr>
                                    <th>Nama</th>
                                    <td><?= $mahasiswa['nama'] ?></td>
                                </tr>
                                <tr>
                                    <th>Jurusan</th>
                                    <td><?= $mahasiswa['jurusan'] ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Daftar Nilai Terbaru -->
            <div class="card">
                <div class="card-header">
                    <h5>Nilai Terbaru</h5>
                </div>
                <div class="card-body">
                    <?php if (count($nilai) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Mata Kuliah</th>
                                        <th>Nilai</th>
                                        <th>Semester</th>
                                        <th>Tahun Akademik</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($nilai as $n): ?>
                                        <tr>
                                            <td><?= $n['mata_kuliah'] ?></td>
                                            <td>
                                                <span class="badge bg-<?= $n['nilai'] >= 75 ? 'success' : ($n['nilai'] >= 60 ? 'warning' : 'danger') ?>">
                                                    <?= $n['nilai'] ?>
                                                </span>
                                            </td>
                                            <td><?= $n['semester'] ?></td>
                                            <td><?= $n['tahun_akademik'] ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted">Belum ada nilai yang tercatat.</p>
                    <?php endif; ?>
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