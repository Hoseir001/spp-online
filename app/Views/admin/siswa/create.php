<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm border-0" style="max-width: 600px;">
    <div class="card-header bg-primary text-white py-3">
        <h6 class="m-0 fw-bold">Tambah Data Siswa Baru</h6>
    </div>
    <div class="card-body">
        <?php $errors = session('errors'); ?>
        <form action="/admin/siswa/store" method="POST">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">NIS (Nomor Induk Siswa)</label>
                <input type="text" name="nis" class="form-control <?= isset($errors['nis']) ? 'is-invalid' : '' ?>" value="<?= old('nis') ?>" required>
                <div class="invalid-feedback"><?= $errors['nis'] ?? '' ?></div>
            </div>
            <div class="mb-3">
                <label class="form-label">NISN (Nasional)</label>
                <input type="text" name="nisn" class="form-control" value="<?= old('nisn') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Lengkap Siswa</label>
                <input type="text" name="nama_siswa" class="form-control" value="<?= old('nama_siswa') ?>" required>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" class="form-control" value="<?= old('tempat_lahir') ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" name="tgl_lahir" class="form-control" value="<?= old('tgl_lahir') ?>">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-select" required>
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Tautkan Orang Tua (Opsional)</label>
                <select name="id_orang_tua" class="form-select">
                    <option value="">-- Pilih Orang Tua/Wali (Belum ada) --</option>
                    <?php foreach ($orang_tua as $o): ?>
                        <option value="<?= $o['id_orang_tua'] ?>"><?= esc($o['nama_orang_tua']) ?> (<?= esc($o['telepon']) ?>)</option>
                    <?php endforeach; ?>
                </select>
                <div class="form-text small text-muted">Orang tua baru muncul di daftar ini setelah mendaftar di halaman Wali Murid.</div>
            </div>
            <button type="submit" class="btn btn-primary w-100">Simpan Data Siswa</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>