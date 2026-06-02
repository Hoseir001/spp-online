<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="row">
    <!-- Form Tambah -->
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white py-3">
                <h6 class="m-0 fw-bold">Tambah Tahun Pelajaran</h6>
            </div>
            <div class="card-body">
                <form action="/admin/tahun-pelajaran/store" method="POST">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label">Tahun Akademik</label>
                        <input type="text" name="tahun_akademik" class="form-control" placeholder="Contoh: 2025/2026" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Semester</label>
                        <select name="semester" class="form-select" required>
                            <option value="Ganjil">Ganjil</option>
                            <option value="Genap">Genap</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Simpan</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Tabel Data -->
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 fw-bold text-dark">Daftar Tahun Pelajaran</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="px-4">Tahun Akademik</th>
                                <th>Semester</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tahun_pelajaran as $tp): ?>
                            <tr>
                                <td class="px-4 fw-medium"><?= esc($tp['tahun_akademik']) ?></td>
                                <td><?= esc($tp['semester']) ?></td>
                                <td class="text-center">
                                    <?php if ($tp['status'] === 'Aktif'): ?>
                                        <span class="badge bg-success">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Tidak Aktif</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if ($tp['status'] !== 'Aktif'): ?>
                                        <a href="/admin/tahun-pelajaran/toggle/<?= $tp['id_tahun'] ?>" class="btn btn-sm btn-outline-success">Aktifkan</a>
                                        <a href="/admin/tahun-pelajaran/delete/<?= $tp['id_tahun'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</a>
                                    <?php else: ?>
                                        <span class="text-muted small">Aktif (Kunci)</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>