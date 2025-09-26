<?php
include '../../includes/functions.php';
requireMahasiswa();
include '../../config/database.php';

// Ambil semua nilai mahasiswa
$stmt = $pdo->prepare("
    SELECT mk.kode, mk.nama as mata_kuliah, mk.sks, n.nilai, n.semester, n.tahun_akademik 
    FROM nilai n 
    JOIN mata_kuliah mk ON n.mata_kuliah_id = mk.id 
    WHERE n.mahasiswa_id = ?
    ORDER BY n.tahun_akademik DESC, n.semester DESC
");
$stmt->execute([$_SESSION['user_id']]);
$nilai = $stmt->fetchAll();

// Hitung IPK
$total_sks = 0;
$total_bobot = 0;

foreach ($nilai as $n) {
    $bobot = 0;
    if ($n['nilai'] >= 85) $bobot = 4;
    elseif ($n['nilai'] >= 80) $bobot = 3.7;
    elseif ($n['nilai'] >= 75) $bobot = 3.3;
    elseif ($n['nilai'] >= 70) $bobot = 3;
    elseif ($n['nilai'] >= 65) $bobot = 2.7;
    elseif ($n['nilai'] >= 60) $bobot = 2.3;
    elseif ($n['nilai'] >= 55) $bobot = 2;
    elseif ($n['nilai'] >= 40) $bobot = 1;

    $total_bobot += $bobot * $n['sks'];
    $total_sks += $n['sks'];
}

$ipk = $total_sks > 0 ? $total_bobot / $total_sks : 0;
?>

<?php include '../../includes/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <nav class="col-md-3 col-lg-2 d-md-block bg-light sidebar">
            <div class="position-sticky pt-3">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">
                            Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="nilai.php">
                            Lihat Nilai
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Data Nilai</h1>
            </div>

            <!-- IPK -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card bg-primary text-white">
                        <div class="card-body text-center">
                            <h5>IPK</h5>
                            <h2><?= number_format($ipk, 2) ?></h2>
                            <small>Total SKS: <?= $total_sks ?></small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabel Nilai -->
            <div class="card">
                <div class="card-header">
                    <h5>Daftar Nilai</h5>
                </div>
                <div class="card-body">
                    <?php if (count($nilai) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Kode</th>
                                        <th>Mata Kuliah</th>
                                        <th>SKS</th>
                                        <th>Nilai</th>
                                        <th>Grade</th>
                                        <th>Semester</th>
                                        <th>Tahun Akademik</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($nilai as $n):
                                        $grade = '';
                                        if ($n['nilai'] >= 85) $grade = 'A';
                                        elseif ($n['nilai'] >= 80) $grade = 'A-';
                                        elseif ($n['nilai'] >= 75) $grade = 'B+';
                                        elseif ($n['nilai'] >= 70) $grade = 'B';
                                        elseif ($n['nilai'] >= 65) $grade = 'B-';
                                        elseif ($n['nilai'] >= 60) $grade = 'C+';
                                        elseif ($n['nilai'] >= 55) $grade = 'C';
                                        elseif ($n['nilai'] >= 40) $grade = 'D';
                                        else $grade = 'E';
                                    ?>
                                        <tr>
                                            <td><?= $n['kode'] ?></td>
                                            <td><?= $n['mata_kuliah'] ?></td>
                                            <td><?= $n['sks'] ?></td>
                                            <td>
                                                <span class="badge bg-<?= $n['nilai'] >= 75 ? 'success' : ($n['nilai'] >= 60 ? 'warning' : 'danger') ?>">
                                                    <?= $n['nilai'] ?>
                                                </span>
                                            </td>
                                            <td><strong><?= $grade ?></strong></td>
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