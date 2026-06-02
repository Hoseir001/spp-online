<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 fw-bold text-dark">Data Siswa</h6>
        <a href="/admin/siswa/create" class="btn btn-primary btn-sm">Tambah Siswa</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="px-4">NIS</th>
                        <th>NISN</th>
                        <th>Nama Siswa</th>
                        <th>L/P</th>
                        <th>Orang Tua / Wali</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($siswa)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada data siswa.</td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($siswa as $s): ?>
                        <tr>
                            <td class="px-4"><?= esc($s['nis']) ?></td>
                            <td><?= esc($s['nisn'] ?: '-') ?></td>
                            <td class="fw-semibold"><?= esc($s['nama_siswa']) ?></td>
                            <td><?= esc($s['jenis_kelamin']) ?></td>
                            <td><?= esc($s['nama_orang_tua'] ?: 'Belum ditautkan') ?></td>
                            <td class="text-center">
                                <a href="/admin/siswa/edit/<?= $s['nis'] ?>" class="btn btn-sm btn-outline-warning">Edit</a>
                                <a href="/admin/siswa/delete/<?= $s['nis'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data siswa ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>