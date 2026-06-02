<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm border-0" style="max-width: 600px;">
    <div class="card-header bg-primary text-white py-3">
        <h6 class="m-0 fw-bold">Ekspor Laporan Keuangan SPP</h6>
    </div>
    <div class="card-body p-4">
        <form action="/admin/laporan/export" method="POST">
            <?= csrf_field() ?>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Dari Tanggal</label>
                    <input type="date" name="tgl_mulai" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Sampai Tanggal</label>
                    <input type="date" name="tgl_selesai" class="form-control" required>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label fw-bold">Pilih Format Ekspor</label>
                <select name="format" class="form-select" required>
                    <option value="pdf">Ekspor ke PDF (Arsip / Cetak Fisik)</option>
                    <option value="excel">Ekspor ke Excel (Olah Data Lanjutan)</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Unduh Dokumen Laporan</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>