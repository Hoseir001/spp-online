<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pilih Anak - SPP Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center min-vh-100">
<div class="container d-flex justify-content-center">
    <div class="card p-4 shadow-sm" style="width: 100%; max-width: 500px;">
        <h5 class="fw-bold mb-3 text-center">Pilih Data Siswa</h5>
        <p class="text-muted text-center small">Silakan pilih anak yang ingin Anda lihat riwayat atau tagihan SPP-nya.</p>
        
        <div class="list-group">
            <?php if(empty($anak)): ?>
                <div class="alert alert-warning text-center">Belum ada data siswa yang ditautkan ke akun Anda. Silakan hubungi pihak sekolah.</div>
            <?php else: ?>
                <?php foreach($anak as $a): ?>
                    <a href="/wali/set-anak/<?= $a['nis'] ?>" class="list-group-item list-group-item-action py-3">
                        <div class="d-flex w-100 justify-content-between">
                            <h6 class="mb-1 fw-bold"><?= esc($a['nama_siswa']) ?></h6>
                            <small class="text-primary">Pilih &raquo;</small>
                        </div>
                        <small class="text-muted">NIS: <?= esc($a['nis']) ?> | Jenis Kelamin: <?= esc($a['jenis_kelamin']) ?></small>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <hr>
        <a href="/logout" class="btn btn-outline-danger btn-sm">Keluar</a>
    </div>
</div>
</body>
</html>