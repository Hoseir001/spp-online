<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<!-- Filter Pencarian -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-4">
        <form action="/admin/tagihan" method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label fw-bold">Tahun Pelajaran</label>
                <select name="id_tahun" class="form-select">
                    <option value="">-- Semua Tahun --</option>
                    <?php foreach ($tahun_pelajaran as $tp): ?>
                        <option value="<?= $tp['id_tahun'] ?>" <?= $selected_tahun == $tp['id_tahun'] ? 'selected' : '' ?>>
                            <?= esc($tp['tahun_akademik']) ?> (<?= esc($tp['semester']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold">Kelas</label>
                <select name="id_kelas" class="form-select">
                    <option value="">-- Semua Kelas --</option>
                    <?php foreach ($kelas as $k): ?>
                        <option value="<?= $k['id_kelas'] ?>" <?= $selected_kelas == $k['id_kelas'] ? 'selected' : '' ?>>
                            <?= esc($k['nama_kelas']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold">Status Pembayaran</label>
                <select name="status" class="form-select">
                    <option value="">-- Semua Status --</option>
                    <option value="Belum_bayar" <?= $selected_status == 'Belum_bayar' ? 'selected' : '' ?>>Belum Bayar</option>
                    <option value="Lunas" <?= $selected_status == 'Lunas' ? 'selected' : '' ?>>Lunas</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary w-100 py-2">Filter</button>
                <a href="/admin/tagihan/create" class="btn btn-success w-100 py-2">Buat Tagihan</a>
            </div>
        </form>
    </div>
</div>

<!-- Daftar Data -->
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <h6 class="m-0 fw-bold text-dark">Daftar Tagihan SPP Siswa</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="px-4">Nama Siswa</th>
                        <th>NIS</th>
                        <th>Kelas</th>
                        <th>Bulan Tagihan</th>
                        <th>Nominal</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($tagihan)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Tidak ada data tagihan yang sesuai dengan filter pencarian.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($tagihan as $t): ?>
                        <tr>
                            <td class="px-4 fw-bold"><?= esc($t['nama_siswa']) ?></td>
                            <td><?= esc($t['nis']) ?></td>
                            <td><?= esc($t['nama_kelas'] ?: 'Belum diset') ?></td>
                            <td><span class="badge bg-light text-dark py-2 px-3 fw-medium"><?= esc($t['bulan']) ?> - <?= esc($t['tahun_akademik']) ?></span></td>
                            <td class="fw-semibold text-primary">Rp <?= number_format($t['nominal'], 0, ',', '.') ?></td>
                            <td class="text-center">
                                <?php if ($t['status_tagihan'] === 'Lunas'): ?>
                                    <span class="badge bg-success">Lunas</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Belum Bayar</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if ($t['status_tagihan'] === 'Belum_bayar'): ?>
                                    <a href="/admin/tagihan/delete/<?= $t['id_tagihan'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus tagihan ini?')">Hapus</a>
                                <?php else: ?>
                                    <span class="text-muted small">Lunas (Kunci)</span>
                                <?php endif; ?>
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