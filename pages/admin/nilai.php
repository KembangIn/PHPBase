<?php
include '../../includes/functions.php';
requireAdmin();
include '../../config/database.php';

$success = '';

// Cek apakah form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // Create Nilai
    if ($action === 'create_nilai') {
        $mahasiswa_id = $_POST['mahasiswa_id'];
        $mata_kuliah_id = $_POST['mata_kuliah_id'];
        $nilai = $_POST['nilai'];
        $semester = $_POST['semester'];
        $tahun_akademik = $_POST['tahun_akademik'];

        // Cek apakah nilai sudah ada
        $stmt = $pdo->prepare("SELECT id FROM nilai WHERE mahasiswa_id = ? AND mata_kuliah_id = ? AND semester = ? AND tahun_akademik = ?");
        $stmt->execute([$mahasiswa_id, $mata_kuliah_id, $semester, $tahun_akademik]);
        $existing = $stmt->fetch();

        if ($existing) {
            $error = "Nilai untuk mata kuliah ini pada semester dan tahun akademik yang sama sudah ada!";
        } else {
            $stmt = $pdo->prepare("INSERT INTO nilai (mahasiswa_id, mata_kuliah_id, nilai, semester, tahun_akademik) VALUES (?, ?, ?, ?, ?)");
            if ($stmt->execute([$mahasiswa_id, $mata_kuliah_id, $nilai, $semester, $tahun_akademik])) {
                $success = "Data nilai berhasil ditambahkan!";
            } else {
                $error = "Gagal menambahkan data nilai!";
            }
        }
    }

    // Update Nilai
    if ($action === 'update_nilai') {
        $id = $_POST['id'];
        $nilai = $_POST['nilai'];
        $semester = $_POST['semester'];
        $tahun_akademik = $_POST['tahun_akademik'];

        $stmt = $pdo->prepare("UPDATE nilai SET nilai=?, semester=?, tahun_akademik=? WHERE id=?");
        if ($stmt->execute([$nilai, $semester, $tahun_akademik, $id])) {
            $success = "Data nilai berhasil diupdate!";
        } else {
            $error = "Gagal mengupdate data nilai!";
        }
    }

    // Delete Nilai
    if ($action === 'delete_nilai') {
        $id = $_POST['id'];

        $stmt = $pdo->prepare("DELETE FROM nilai WHERE id=?");
        if ($stmt->execute([$id])) {
            $success = "Data nilai berhasil dihapus!";
        } else {
            $error = "Gagal menghapus data nilai!";
        }
    }
}

// Read Data
$stmt = $pdo->query("
    SELECT n.*, m.nim, m.nama as nama_mahasiswa, mk.kode, mk.nama as mata_kuliah, mk.sks
    FROM nilai n 
    JOIN mahasiswa m ON n.mahasiswa_id = m.id 
    JOIN mata_kuliah mk ON n.mata_kuliah_id = mk.id 
    ORDER BY n.tahun_akademik DESC, n.semester DESC, m.nama ASC
");
$nilai = $stmt->fetchAll();

// Data untuk dropdown
$mahasiswa = $pdo->query("SELECT * FROM mahasiswa ORDER BY nama")->fetchAll();
$mata_kuliah = $pdo->query("SELECT * FROM mata_kuliah ORDER BY nama")->fetchAll();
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
                        <a class="nav-link" href="mahasiswa.php">
                            Data Mahasiswa
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="nilai.php">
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
                <h1 class="h2">Data Nilai</h1>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahNilaiModal">
                    <i class="fas fa-plus"></i> Tambah Nilai
                </button>
            </div>

            <?php if (isset($success) && !empty($success)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= $success ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (isset($error) && !empty($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= $error ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>NIM</th>
                            <th>Mahasiswa</th>
                            <th>Mata Kuliah</th>
                            <th>SKS</th>
                            <th>Nilai</th>
                            <th>Grade</th>
                            <th>Semester</th>
                            <th>Tahun Akademik</th>
                            <th width="120">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($nilai) > 0): ?>
                            <?php foreach ($nilai as $index => $n):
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
                                    <td><?= $index + 1 ?></td>
                                    <td><?= htmlspecialchars($n['nim']) ?></td>
                                    <td><?= htmlspecialchars($n['nama_mahasiswa']) ?></td>
                                    <td><?= htmlspecialchars($n['mata_kuliah']) ?></td>
                                    <td><?= $n['sks'] ?></td>
                                    <td>
                                        <span class="badge bg-<?= $n['nilai'] >= 75 ? 'success' : ($n['nilai'] >= 60 ? 'warning' : 'danger') ?>">
                                            <?= $n['nilai'] ?>
                                        </span>
                                    </td>
                                    <td><strong><?= $grade ?></strong></td>
                                    <td><?= $n['semester'] ?></td>
                                    <td><?= $n['tahun_akademik'] ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-warning"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editNilaiModal"
                                            data-id="<?= $n['id'] ?>"
                                            data-nilai="<?= $n['nilai'] ?>"
                                            data-semester="<?= $n['semester'] ?>"
                                            data-tahun="<?= $n['tahun_akademik'] ?>"
                                            title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>

                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="action" value="delete_nilai">
                                            <input type="hidden" name="id" value="<?= $n['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Yakin ingin menghapus nilai ini?')"
                                                title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="10" class="text-center text-muted">Tidak ada data nilai</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>

<!-- Modal Tambah Nilai -->
<div class="modal fade" id="tambahNilaiModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <input type="hidden" name="action" value="create_nilai">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Nilai</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Mahasiswa <span class="text-danger">*</span></label>
                        <select class="form-select" name="mahasiswa_id" required>
                            <option value="">Pilih Mahasiswa</option>
                            <?php foreach ($mahasiswa as $m): ?>
                                <option value="<?= $m['id'] ?>"><?= $m['nim'] ?> - <?= $m['nama'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mata Kuliah <span class="text-danger">*</span></label>
                        <select class="form-select" name="mata_kuliah_id" required>
                            <option value="">Pilih Mata Kuliah</option>
                            <?php foreach ($mata_kuliah as $mk): ?>
                                <option value="<?= $mk['id'] ?>"><?= $mk['kode'] ?> - <?= $mk['nama'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nilai <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" max="100" class="form-control" name="nilai" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Semester <span class="text-danger">*</span></label>
                        <select class="form-select" name="semester" required>
                            <option value="Ganjil">Ganjil</option>
                            <option value="Genap">Genap</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tahun Akademik <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="tahun_akademik" placeholder="Contoh: 2023/2024" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Nilai -->
<div class="modal fade" id="editNilaiModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <input type="hidden" name="action" value="update_nilai">
                <input type="hidden" name="id" id="editNilaiId">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Nilai</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nilai <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" max="100" class="form-control" name="nilai" id="editNilai" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Semester <span class="text-danger">*</span></label>
                        <select class="form-select" name="semester" id="editSemester" required>
                            <option value="Ganjil">Ganjil</option>
                            <option value="Genap">Genap</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tahun Akademik <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="tahun_akademik" id="editTahun" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('editNilaiModal').addEventListener('show.bs.modal', function(event) {
        var button = event.relatedTarget;
        document.getElementById('editNilaiId').value = button.getAttribute('data-id');
        document.getElementById('editNilai').value = button.getAttribute('data-nilai');
        document.getElementById('editSemester').value = button.getAttribute('data-semester');
        document.getElementById('editTahun').value = button.getAttribute('data-tahun');
    });
</script>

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