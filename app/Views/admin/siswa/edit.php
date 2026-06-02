<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm border-0" style="max-width: 600px;">
    <div class="card-header bg-warning py-3">
        <h6 class="m-0 fw-bold text-dark">Edit Data Siswa</h6>
    </div>
    <div class="card-body">
        <form action="/admin/siswa/update/<?= $siswa['nis'] ?>" method="POST">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">NIS (Tidak Dapat Diubah)</label>
                <input type="text" class="form-control bg-light" value="<?= esc($siswa['nis']) ?>" readonly>
            </div>
            <div class="mb-3">
                <label class="form-label">NISN (Nasional)</label>
                <input type="text" name="nisn" class="form-control" value="<?= esc($siswa['nisn']) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Lengkap Siswa</label>
                <input type="text" name="nama_siswa" class="form-control" value="<?= esc($siswa['nama_siswa']) ?>" required>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" class="form-control" value="<?= esc($siswa['tempat_lahir']) ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" name="tgl_lahir" class="form-control" value="<?= esc($siswa['tgl_lahir']) ?>">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-select" required>
                    <option value="L" <?= $siswa['jenis_kelamin'] == 'L' ? 'selected' : '' ?>>Laki-laki</option>
                    <option value="P" <?= $siswa['jenis_kelamin'] == 'P' ? 'selected' : '' ?>>Perempuan</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Tautkan Orang Tua</label>
                <select name="id_orang_tua" class="form-select">
                    <option value="">-- Pilih Orang Tua/Wali (Belum ada) --</option>
                    <?php foreach ($orang_tua as $o): ?>
                        <option value="<?= $o['id_orang_tua'] ?>" <?= $siswa['id_orang_tua'] == $o['id_orang_tua'] ? 'selected' : '' ?>><?= esc($o['nama_orang_tua']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-warning w-100">Perbarui Data Siswa</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>