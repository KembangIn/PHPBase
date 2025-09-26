<?php
include '../../includes/functions.php';
requireAdmin();
include '../../config/database.php';

$success = '';

// Cek apakah form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // Create
    if ($action === 'create') {
        $nim = $_POST['nim'];
        $nama = $_POST['nama'];
        $jurusan = $_POST['jurusan'];
        $password = md5($_POST['password']);

        // Cek apakah NIM sudah ada
        $stmt = $pdo->prepare("SELECT id FROM mahasiswa WHERE nim = ?");
        $stmt->execute([$nim]);
        $existing = $stmt->fetch();

        if ($existing) {
            $error = "NIM sudah terdaftar!";
        } else {
            $stmt = $pdo->prepare("INSERT INTO mahasiswa (nim, nama, jurusan, password) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$nim, $nama, $jurusan, $password])) {
                $success = "Data mahasiswa berhasil ditambahkan!";
            } else {
                $error = "Gagal menambahkan data mahasiswa!";
            }
        }
    }

    // Update
    if ($action === 'update') {
        $id = $_POST['id'];
        $nim = $_POST['nim'];
        $nama = $_POST['nama'];
        $jurusan = $_POST['jurusan'];

        // Cek apakah NIM sudah ada (kecuali untuk data yang sama)
        $stmt = $pdo->prepare("SELECT id FROM mahasiswa WHERE nim = ? AND id != ?");
        $stmt->execute([$nim, $id]);
        $existing = $stmt->fetch();

        if ($existing) {
            $error = "NIM sudah terdaftar oleh mahasiswa lain!";
        } else {
            $stmt = $pdo->prepare("UPDATE mahasiswa SET nim=?, nama=?, jurusan=? WHERE id=?");
            if ($stmt->execute([$nim, $nama, $jurusan, $id])) {
                $success = "Data mahasiswa berhasil diupdate!";
            } else {
                $error = "Gagal mengupdate data mahasiswa!";
            }
        }
    }

    // Delete
    if ($action === 'delete') {
        $id = $_POST['id'];

        // Cek apakah mahasiswa memiliki nilai
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM nilai WHERE mahasiswa_id = ?");
        $stmt->execute([$id]);
        $hasNilai = $stmt->fetchColumn();

        if ($hasNilai > 0) {
            $error = "Tidak dapat menghapus mahasiswa yang sudah memiliki nilai!";
        } else {
            $stmt = $pdo->prepare("DELETE FROM mahasiswa WHERE id=?");
            if ($stmt->execute([$id])) {
                $success = "Data mahasiswa berhasil dihapus!";
            } else {
                $error = "Gagal menghapus data mahasiswa!";
            }
        }
    }
}

// Read data mahasiswa
$stmt = $pdo->query("SELECT * FROM mahasiswa ORDER BY nama");
$mahasiswa = $stmt->fetchAll();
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
                        <a class="nav-link active" href="mahasiswa.php">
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
                <h1 class="h2">Data Mahasiswa</h1>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahModal">
                    <i class="fas fa-plus"></i> Tambah Mahasiswa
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
                            <th>Nama</th>
                            <th>Jurusan</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($mahasiswa) > 0): ?>
                            <?php foreach ($mahasiswa as $index => $m): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><?= htmlspecialchars($m['nim']) ?></td>
                                    <td><?= htmlspecialchars($m['nama']) ?></td>
                                    <td><?= htmlspecialchars($m['jurusan']) ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-warning"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editModal"
                                            data-id="<?= $m['id'] ?>"
                                            data-nim="<?= $m['nim'] ?>"
                                            data-nama="<?= $m['nama'] ?>"
                                            data-jurusan="<?= $m['jurusan'] ?>"
                                            title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>

                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?= $m['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Yakin ingin menghapus mahasiswa <?= htmlspecialchars($m['nama']) ?>?')"
                                                title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted">Tidak ada data mahasiswa</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>

<!-- Modal Tambah Mahasiswa -->
<div class="modal fade" id="tambahModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <input type="hidden" name="action" value="create">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Mahasiswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">NIM <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="nim" required
                            pattern="[0-9]+" title="NIM harus berupa angka">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="nama" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jurusan <span class="text-danger">*</span></label>
                        <select class="form-select" name="jurusan" required>
                            <option value="">Pilih Jurusan</option>
                            <option value="Teknik Informatika">Teknik Informatika</option>
                            <option value="Sistem Informasi">Sistem Informasi</option>
                            <option value="Teknik Komputer">Teknik Komputer</option>
                            <option value="Manajemen Informatika">Manajemen Informatika</option>
                            <option value="Teknologi Informasi">Teknologi Informasi</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" name="password" required
                            minlength="6" placeholder="Minimal 6 karakter">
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

<!-- Modal Edit Mahasiswa -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="id" id="editId">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Mahasiswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">NIM <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="nim" id="editNim" required
                            pattern="[0-9]+" title="NIM harus berupa angka">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="nama" id="editNama" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jurusan <span class="text-danger">*</span></label>
                        <select class="form-select" name="jurusan" id="editJurusan" required>
                            <option value="">Pilih Jurusan</option>
                            <option value="Teknik Informatika">Teknik Informatika</option>
                            <option value="Sistem Informasi">Sistem Informasi</option>
                            <option value="Teknik Komputer">Teknik Komputer</option>
                            <option value="Manajemen Informatika">Manajemen Informatika</option>
                            <option value="Teknologi Informasi">Teknologi Informasi</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control" name="password"
                            placeholder="Kosongkan jika tidak ingin mengubah">
                        <small class="text-muted">Biarkan kosong jika tidak ingin mengubah password</small>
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
    document.getElementById('editModal').addEventListener('show.bs.modal', function(event) {
        var button = event.relatedTarget;
        document.getElementById('editId').value = button.getAttribute('data-id');
        document.getElementById('editNim').value = button.getAttribute('data-nim');
        document.getElementById('editNama').value = button.getAttribute('data-nama');
        document.getElementById('editJurusan').value = button.getAttribute('data-jurusan');
    });

    // Validasi form
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function(e) {
            const inputs = this.querySelectorAll('input[required], select[required]');
            let valid = true;

            inputs.forEach(input => {
                if (!input.value.trim()) {
                    valid = false;
                    input.classList.add('is-invalid');
                } else {
                    input.classList.remove('is-invalid');
                }
            });

            if (!valid) {
                e.preventDefault();
                alert('Harap lengkapi semua field yang wajib diisi!');
            }
        });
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