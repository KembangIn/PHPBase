<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Pengelolaan Nilai Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />
    <style>
        .navbar-brand {
            font-weight: bold;
        }

        .sidebar {
            min-height: 100vh;
        }

        .content {
            padding: 20px;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="../index.php">Sistem Nilai Mahasiswa</a>
            <div class="navbar-nav ms-auto">
                <?php if (isLoggedIn()): ?>
                    <span class="navbar-text me-3">Halo, <?= $_SESSION['nama'] ?></span>
                    <a class="nav-link" href="/auth/logout.php">Logout</a>
                <?php else: ?>
                    <a class="nav-link" href="/auth/login.php">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>