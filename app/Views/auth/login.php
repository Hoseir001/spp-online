<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SPP Online SDS Muhammadiyah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card p-4 shadow-sm" style="width: 100%; max-width: 400px;">
        <div class="text-center mb-4">
            <h5 class="fw-bold">SPP Online</h5>
            <small class="text-muted">SDS Muhammadiyah Soekarno Hatta</small>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger text-center py-2"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success text-center py-2"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>

        <form action="/loginProcess" method="POST">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="username" class="form-label">Username atau Email</label>
                <input type="text" name="username" id="username" class="form-control" value="<?= old('username') ?>" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Kata Sandi</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 mb-3">Masuk</button>
        </form>

        <hr>
        <div class="text-center">
            <p class="mb-1 small">Belum punya akun?</p>
            <a href="/register/wali" class="btn btn-outline-secondary btn-sm w-100 mb-2">Daftar Wali Murid</a>
            <div class="d-flex justify-content-between mt-2">
                <a href="/register/admin" class="small text-decoration-none">Daftar Admin</a>
                <a href="/register/kepsek" class="small text-decoration-none">Daftar Kepsek</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>