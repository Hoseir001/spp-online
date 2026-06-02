<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Kepala Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center min-vh-100">
<div class="container d-flex justify-content-center">
    <div class="card p-4 shadow-sm" style="width: 100%; max-width: 450px;">
        <h5 class="fw-bold mb-3 text-center">Registrasi Kepala Sekolah</h5>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger py-2 text-center"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <?php $errors = session('errors'); ?>

        <form action="/register/kepsek/process" method="POST">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control <?= isset($errors['username']) ? 'is-invalid' : '' ?>" value="<?= old('username') ?>" required>
                <div class="invalid-feedback"><?= $errors['username'] ?? '' ?></div>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" value="<?= old('email') ?>" required>
                <div class="invalid-feedback"><?= $errors['email'] ?? '' ?></div>
            </div>
            <div class="mb-3">
                <label class="form-label">Kode Otorisasi Khusus Kepala Sekolah</label>
                <input type="password" name="kode_otoritas" class="form-control" placeholder="Masukkan kode otorisasi kepsek" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Kata Sandi</label>
                <input type="password" name="password" class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>" required>
                <div class="invalid-feedback"><?= $errors['password'] ?? '' ?></div>
            </div>
            <div class="mb-3">
                <label class="form-label">Konfirmasi Kata Sandi</label>
                <input type="password" name="conf_password" class="form-control <?= isset($errors['conf_password']) ? 'is-invalid' : '' ?>" required>
                <div class="invalid-feedback"><?= $errors['conf_password'] ?? '' ?></div>
            </div>
            <button type="submit" class="btn btn-info text-white w-100">Daftar Kepala Sekolah</button>
            <a href="/login" class="d-block text-center mt-3 small text-decoration-none">Sudah punya akun? Login</a>
        </form>
    </div>
</div>
</body>
</html>