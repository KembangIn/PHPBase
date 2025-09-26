<?php include '../includes/functions.php'; ?>
<?php include '../includes/header.php'; ?>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-8 mx-auto text-center">
            <h1 class="display-4 mb-4">Sistem Pengelolaan Nilai Mahasiswa</h1>
            <p class="lead">Aplikasi untuk mengelola data mahasiswa dan nilai akademik</p>

            <div class="row mt-5">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Login sebagai Admin</h5>
                            <p class="card-text">Kelola data mahasiswa dan nilai</p>
                            <a href="../auth/login.php" class="btn btn-primary">
                                Login Admin
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Login sebagai Mahasiswa</h5>
                            <p class="card-text">Lihat nilai dan informasi akademik</p>
                            <a href="../auth/login.php" class="btn btn-success">
                                Login Mahasiswa
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>