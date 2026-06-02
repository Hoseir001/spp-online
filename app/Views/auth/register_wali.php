<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Wali Murid</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-5">
<div class="container d-flex justify-content-center">
    <div class="card p-4 shadow-sm" style="width: 100%; max-width: 500px;">
        <h5 class="fw-bold mb-3 text-center">Registrasi Wali Murid</h5>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger text-center py-2"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <?php $errors = session('errors'); ?>

        <form action="/register/wali/process" method="POST">
            <?= csrf_field() ?>
            
            <div class="mb-3">
                <label class="form-label">NIS Siswa (Anak)</label>
                <input type="text" name="nis" class="form-control <?= isset($errors['nis']) ? 'is-invalid' : '' ?>" value="<?= old('nis') ?>" placeholder="Contoh: 1001" required>
                <div class="invalid-feedback"><?= $errors['nis'] ?? '' ?></div>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Lengkap Orang Tua / Wali</label>
                <input type="text" name="nama_orang_tua" class="form-control <?= isset($errors['nama_orang_tua']) ? 'is-invalid' : '' ?>" value="<?= old('nama_orang_tua') ?>" required>
                <div class="invalid-feedback"><?= $errors['nama_orang_tua'] ?? '' ?></div>
            </div>

            <div class="mb-3">
                <label class="form-label">Nomor Telepon/WA</label>
                <input type="text" name="telepon" class="form-control <?= isset($errors['telepon']) ? 'is-invalid' : '' ?>" value="<?= old('telepon') ?>" required>
                <div class="invalid-feedback"><?= $errors['telepon'] ?? '' ?></div>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat Lengkap</label>
                <textarea name="alamat" class="form-control" rows="2"><?= old('alamat') ?></textarea>
            </div>

            <hr>

            <div class="mb-3">
                <label class="form-label">Username Akun</label>
                <input type="text" name="username" class="form-control <?= isset($errors['username']) ? 'is-invalid' : '' ?>" value="<?= old('username') ?>" required>
                <div class="invalid-feedback"><?= $errors['username'] ?? '' ?></div>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" value="<?= old('email') ?>" required>
                <div class="invalid-feedback"><?= $errors['email'] ?? '' ?></div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kata Sandi</label>
                    <input type="password" name="password" class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>" required>
                    <div class="invalid-feedback"><?= $errors['password'] ?? '' ?></div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Konfirmasi Kata Sandi</label>
                    <input type="password" name="conf_password" class="form-control <?= isset($errors['conf_password']) ? 'is-invalid' : '' ?>" required>
                    <div class="invalid-feedback"><?= $errors['conf_password'] ?? '' ?></div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100">Daftar</button>
            <a href="/login" class="d-block text-center mt-3 small text-decoration-none">Sudah punya akun? Login</a>
        </form>
    </div>
</div>
</body>
</html>