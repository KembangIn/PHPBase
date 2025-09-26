<?php
include '../../includes/functions.php';
requireAdmin();
include '../../config/database.php';

$success = '';

// Cek apakah form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // Create Mata Kuliah
    if ($action === 'create') {
        $kode = $_POST['kode'];
        $nama = $_POST['nama'];
        $sks = $_POST['sks'];
        $semester = $_POST['semester'];
        $jurusan = $_POST['jurusan'];
        $deskripsi = $_POST['deskripsi'];

        // Cek apakah kode mata kuliah sudah ada
        $stmt = $pdo->prepare("SELECT id FROM mata_kuliah WHERE kode = ?");
        $stmt->execute([$kode]);
        $existing = $stmt->fetch();

        if ($existing) {
            $error = "Kode mata kuliah sudah terdaftar!";
        } else {
            $stmt = $pdo->prepare("INSERT INTO mata_kuliah (kode, nama, sks, semester, jurusan, deskripsi) VALUES (?, ?, ?, ?, ?, ?)");
            if ($stmt->execute([$kode, $nama, $sks, $semester, $jurusan, $deskripsi])) {
                $success = "Data mata kuliah berhasil ditambahkan!";
            } else {
                $error = "Gagal menambahkan data mata kuliah!";
            }
        }
    }

    // Update Mata Kuliah
    if ($action === 'update') {
        $id = $_POST['id'];
        $kode = $_POST['kode'];
        $nama = $_POST['nama'];
        $sks = $_POST['sks'];
        $semester = $_POST['semester'];
        $jurusan = $_POST['jurusan'];
        $deskripsi = $_POST['deskripsi'];

        // Cek apakah kode sudah ada (kecuali untuk data yang sama)
        $stmt = $pdo->prepare("SELECT id FROM mata_kuliah WHERE kode = ? AND id != ?");
        $stmt->execute([$kode, $id]);
        $existing = $stmt->fetch();

        if ($existing) {
            $error = "Kode mata kuliah sudah terdaftar oleh mata kuliah lain!";
        } else {
            $stmt = $pdo->prepare("UPDATE mata_kuliah SET kode=?, nama=?, sks=?, semester=?, jurusan=?, deskripsi=? WHERE id=?");
            if ($stmt->execute([$kode, $nama, $sks, $semester, $jurusan, $deskripsi, $id])) {
                $success = "Data mata kuliah berhasil diupdate!";
            } else {
                $error = "Gagal mengupdate data mata kuliah!";
            }
        }
    }

    // Delete Mata Kuliah
    if ($action === 'delete') {
        $id = $_POST['id'];

        // Cek apakah mata kuliah memiliki nilai
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM nilai WHERE mata_kuliah_id = ?");
        $stmt->execute([$id]);
        $hasNilai = $stmt->fetchColumn();

        if ($hasNilai > 0) {
            $error = "Tidak dapat menghapus mata kuliah yang sudah memiliki nilai!";
        } else {
            $stmt = $pdo->prepare("DELETE FROM mata_kuliah WHERE id=?");
            if ($stmt->execute([$id])) {
                $success = "Data mata kuliah berhasil dihapus!";
            } else {
                $error = "Gagal menghapus data mata kuliah!";
            }
        }
    }
}

// Read data mata kuliah
$stmt = $pdo->query("SELECT * FROM mata_kuliah ORDER BY semester, kode");
$mata_kuliah = $stmt->fetchAll();

// Hitung total mata kuliah per jurusan
$jurusan_stats = $pdo->query("
    SELECT jurusan, COUNT(*) as total 
    FROM mata_kuliah 
    GROUP BY jurusan
")->fetchAll();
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
                        <a class="nav-link" href="nilai.php">
                            Data Nilai
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="matakuliah.php">
                            Data Mata Kuliah
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Data Mata Kuliah</h1>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahModal">
                    <i class="fas fa-plus"></i> Tambah Mata Kuliah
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

            <!-- Statistik Mata Kuliah -->
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Statistik Mata Kuliah per Jurusan</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <?php foreach ($jurusan_stats as $stat): ?>
                                    <div class="col-md-4 mb-2">
                                        <div class="d-flex justify-content-between align-items-center border p-2 rounded">
                                            <span><?= $stat['jurusan'] ?></span>
                                            <span class="badge bg-primary"><?= $stat['total'] ?> MK</span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Kode</th>
                            <th>Nama Mata Kuliah</th>
                            <th>SKS</th>
                            <th>Semester</th>
                            <th>Jurusan</th>
                            <th>Deskripsi</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($mata_kuliah) > 0): ?>
                            <?php foreach ($mata_kuliah as $index => $mk): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><strong><?= htmlspecialchars($mk['kode']) ?></strong></td>
                                    <td><?= htmlspecialchars($mk['nama']) ?></td>
                                    <td>
                                        <span class="badge bg-info"><?= $mk['sks'] ?> SKS</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">Semester <?= $mk['semester'] ?></span>
                                    </td>
                                    <td><?= htmlspecialchars($mk['jurusan']) ?></td>
                                    <td>
                                        <?= strlen($mk['deskripsi']) > 50 ? substr($mk['deskripsi'], 0, 50) . '...' : $mk['deskripsi'] ?>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-warning"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editModal"
                                            data-id="<?= $mk['id'] ?>"
                                            data-kode="<?= $mk['kode'] ?>"
                                            data-nama="<?= $mk['nama'] ?>"
                                            data-sks="<?= $mk['sks'] ?>"
                                            data-semester="<?= $mk['semester'] ?>"
                                            data-jurusan="<?= $mk['jurusan'] ?>"
                                            data-deskripsi="<?= $mk['deskripsi'] ?>"
                                            title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>

                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?= $mk['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Yakin ingin menghapus mata kuliah <?= htmlspecialchars($mk['nama']) ?>?')"
                                                title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>

                                        <button class="btn btn-sm btn-info"
                                            data-bs-toggle="modal"
                                            data-bs-target="#detailModal"
                                            data-kode="<?= $mk['kode'] ?>"
                                            data-nama="<?= $mk['nama'] ?>"
                                            data-sks="<?= $mk['sks'] ?>"
                                            data-semester="<?= $mk['semester'] ?>"
                                            data-jurusan="<?= $mk['jurusan'] ?>"
                                            data-deskripsi="<?= $mk['deskripsi'] ?>"
                                            title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted">Tidak ada data mata kuliah</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>

<!-- Modal Tambah Mata Kuliah -->
<div class="modal fade" id="tambahModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST">
                <input type="hidden" name="action" value="create">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Mata Kuliah</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Kode Mata Kuliah <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="kode" required
                                    pattern="[A-Za-z0-9]+" title="Kode harus alfanumerik"
                                    placeholder="Contoh: TI001">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Nama Mata Kuliah <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nama" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">SKS <span class="text-danger">*</span></label>
                                <select class="form-select" name="sks" required>
                                    <option value="">Pilih SKS</option>
                                    <option value="1">1 SKS</option>
                                    <option value="2">2 SKS</option>
                                    <option value="3">3 SKS</option>
                                    <option value="4">4 SKS</option>
                                    <option value="6">6 SKS</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Semester <span class="text-danger">*</span></label>
                                <select class="form-select" name="semester" required>
                                    <option value="">Pilih Semester</option>
                                    <?php for ($i = 1; $i <= 8; $i++): ?>
                                        <option value="<?= $i ?>">Semester <?= $i ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Jurusan <span class="text-danger">*</span></label>
                                <select class="form-select" name="jurusan" required>
                                    <option value="">Pilih Jurusan</option>
                                    <option value="Teknik Informatika">Teknik Informatika</option>
                                    <option value="Sistem Informasi">Sistem Informasi</option>
                                    <option value="Teknik Komputer">Teknik Komputer</option>
                                    <option value="Manajemen Informatika">Manajemen Informatika</option>
                                    <option value="Teknologi Informasi">Teknologi Informasi</option>
                                    <option value="Umum">Umum</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi Mata Kuliah</label>
                        <textarea class="form-control" name="deskripsi" rows="3"
                            placeholder="Deskripsi singkat tentang mata kuliah"></textarea>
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

<!-- Modal Edit Mata Kuliah -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="id" id="editId">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Mata Kuliah</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Kode Mata Kuliah <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="kode" id="editKode" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Nama Mata Kuliah <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nama" id="editNama" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">SKS <span class="text-danger">*</span></label>
                                <select class="form-select" name="sks" id="editSks" required>
                                    <option value="1">1 SKS</option>
                                    <option value="2">2 SKS</option>
                                    <option value="3">3 SKS</option>
                                    <option value="4">4 SKS</option>
                                    <option value="6">6 SKS</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Semester <span class="text-danger">*</span></label>
                                <select class="form-select" name="semester" id="editSemester" required>
                                    <?php for ($i = 1; $i <= 8; $i++): ?>
                                        <option value="<?= $i ?>">Semester <?= $i ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Jurusan <span class="text-danger">*</span></label>
                                <select class="form-select" name="jurusan" id="editJurusan" required>
                                    <option value="Teknik Informatika">Teknik Informatika</option>
                                    <option value="Sistem Informasi">Sistem Informasi</option>
                                    <option value="Teknik Komputer">Teknik Komputer</option>
                                    <option value="Manajemen Informatika">Manajemen Informatika</option>
                                    <option value="Teknologi Informasi">Teknologi Informasi</option>
                                    <option value="Umum">Umum</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi Mata Kuliah</label>
                        <textarea class="form-control" name="deskripsi" id="editDeskripsi" rows="3"></textarea>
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

<!-- Modal Detail Mata Kuliah -->
<div class="modal fade" id="detailModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Mata Kuliah</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="30%">Kode</th>
                        <td id="detailKode"></td>
                    </tr>
                    <tr>
                        <th>Nama</th>
                        <td id="detailNama"></td>
                    </tr>
                    <tr>
                        <th>SKS</th>
                        <td id="detailSks"></td>
                    </tr>
                    <tr>
                        <th>Semester</th>
                        <td id="detailSemester"></td>
                    </tr>
                    <tr>
                        <th>Jurusan</th>
                        <td id="detailJurusan"></td>
                    </tr>
                    <tr>
                        <th>Deskripsi</th>
                        <td id="detailDeskripsi"></td>
                    </tr>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
    // Script untuk modal edit
    document.getElementById('editModal').addEventListener('show.bs.modal', function(event) {
        var button = event.relatedTarget;
        document.getElementById('editId').value = button.getAttribute('data-id');
        document.getElementById('editKode').value = button.getAttribute('data-kode');
        document.getElementById('editNama').value = button.getAttribute('data-nama');
        document.getElementById('editSks').value = button.getAttribute('data-sks');
        document.getElementById('editSemester').value = button.getAttribute('data-semester');
        document.getElementById('editJurusan').value = button.getAttribute('data-jurusan');
        document.getElementById('editDeskripsi').value = button.getAttribute('data-deskripsi');
    });

    // Script untuk modal detail
    document.getElementById('detailModal').addEventListener('show.bs.modal', function(event) {
        var button = event.relatedTarget;
        document.getElementById('detailKode').textContent = button.getAttribute('data-kode');
        document.getElementById('detailNama').textContent = button.getAttribute('data-nama');
        document.getElementById('detailSks').textContent = button.getAttribute('data-sks') + ' SKS';
        document.getElementById('detailSemester').textContent = 'Semester ' + button.getAttribute('data-semester');
        document.getElementById('detailJurusan').textContent = button.getAttribute('data-jurusan');
        document.getElementById('detailDeskripsi').textContent = button.getAttribute('data-deskripsi') || '-';
    });

    // Filter table by jurusan
    function filterTable(jurusan) {
        const rows = document.querySelectorAll('tbody tr');
        rows.forEach(row => {
            const jurusanCell = row.cells[5].textContent;
            if (jurusan === 'all' || jurusanCell === jurusan) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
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

    .badge {
        font-size: 0.8em;
    }
</style>

<?php include '../../includes/footer.php'; ?>