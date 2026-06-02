<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <h6 class="m-0 fw-bold text-dark">Monitoring Transaksi Sukses</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="px-4">Order ID</th>
                        <th>Tanggal Transaksi</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Bulan SPP</th>
                        <th>Nominal</th>
                        <th>Metode</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($transaksi)): ?>
                        <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada transaksi pembayaran sukses terdaftar.</td></tr>
                    <?php else: ?>
                        <?php foreach ($transaksi as $t): ?>
                        <tr>
                            <td class="px-4 small text-secondary"><strong><?= esc($t['id_bayar']) ?></strong></td>
                            <td><?= date('d M Y, H:i', strtotime($t['tgl_bayar'])) ?> WIB</td>
                            <td class="fw-bold"><?= esc($t['nama_siswa']) ?> <br><small class="text-muted small">NIS: <?= esc($t['nis']) ?></small></td>
                            <td><?= esc($t['nama_kelas'] ?: '-') ?></td>
                            <td><span class="badge bg-light text-dark border"><?= esc($t['bulan']) ?></span></td>
                            <td class="fw-bold text-primary">Rp <?= number_format($t['nominal'], 0, ',', '.') ?></td>
                            <td><span class="badge bg-light text-dark border"><?= esc(strtoupper($t['metode'])) ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>