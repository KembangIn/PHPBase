<?php
include '../config/database.php';
include '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    if ($role === 'admin') {
        $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ?");
    } else {
        $stmt = $pdo->prepare("SELECT * FROM mahasiswa WHERE nim = ? AND password = ?");
    }

    if ($role === 'admin') {
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['role'] = 'admin';
            redirect('../pages/admin/dashboard.php');
        } else {
            $error = "Username atau password salah!";
        }
    } else {
        $stmt->execute([$username, md5($password)]);
        $user = $stmt->fetch();

        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nim'] = $user['nim'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['role'] = 'mahasiswa';
            redirect('../pages/mahasiswa/dashboard.php');
        } else {
            $error = "NIM atau password salah!";
        }
    }
}
?>

<?php include '../includes/header.php'; ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="text-center">Login</h4>
                </div>
                <div class="card-body">
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label for="role" class="form-label">Login Sebagai</label>
                            <select class="form-select" id="role" name="role" required>
                                <option value="admin">Admin</option>
                                <option value="mahasiswa">Mahasiswa</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="username" class="form-label" id="usernameLabel">Username</label>
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Login</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('role').addEventListener('change', function() {
        const label = document.getElementById('usernameLabel');
        if (this.value === 'mahasiswa') {
            label.textContent = 'NIM';
        } else {
            label.textContent = 'Username';
        }
    });
</script>

<?php include '../includes/footer.php'; ?>