<?= $this->extend('layouts/kepsek') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm border-0" style="max-width: 600px;">
    <div class="card-header bg-primary text-white py-3">
        <h6 class="m-0 fw-bold">Arsip Laporan Bulanan Mandiri</h6>
    </div>
    <div class="card-body p-4">
        <form action="/kepsek/arsip/export" method="POST" target="_blank">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label fw-bold">Pilih Tahun Pelajaran</label>
                <select name="id_tahun" class="form-select" required>
                    <option value="">-- Pilih Tahun Pelajaran --</option>
                    <?php foreach($tahun_list as $t): ?>
                        <option value="<?= $t['id_tahun'] ?>"><?= esc($t['tahun_akademik']) ?> (<?= esc($t['semester']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-4">
                <label class="form-label fw-bold">Pilih Bulan</label>
                <select name="bulan" class="form-select" required>
                    <option value="">-- Pilih Bulan --</option>
                    <?php foreach($bulan_list as $b): ?>
                        <option value="<?= $b ?>"><?= $b ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Buka & Cetak Dokumen Rekap</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>