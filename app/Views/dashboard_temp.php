<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?= esc($title) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand mb-0 h1">SDS Muhammadiyah</span>
        <a href="/logout" class="btn btn-outline-danger btn-sm">Keluar (Logout)</a>
    </div>
</nav>
<div class="container mt-5">
    <div class="card p-5 text-center shadow-sm">
        <h2 class="fw-bold">Selamat Datang, <?= esc(session()->get('username')) ?>!</h2>
        <p class="text-muted">Anda berhasil masuk ke halaman dashboard dengan peran akses: <strong><?= esc($title) ?></strong>.</p>
        <div class="alert alert-info d-inline-block">Fase 1 (Sistem Autentikasi dan Struktur Tabel Database Utama) telah berhasil dieksekusi dengan aman tanpa ada galat (*error*).</div>
    </div>
</div>
</body>
</html>