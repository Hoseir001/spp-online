<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<!-- Tab Pilihan Pembuatan -->
<ul class="nav nav-tabs mb-4" id="tagihanTab" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active fw-bold" id="bulk-tab" data-bs-toggle="tab" data-bs-target="#bulk-pane" type="button" role="tab" aria-controls="bulk-pane" aria-selected="true">Buat Tagihan Massal (Per Kelas)</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link fw-bold" id="individual-tab" data-bs-toggle="tab" data-bs-target="#individual-pane" type="button" role="tab" aria-controls="individual-pane" aria-selected="false">Buat Tagihan Individu (Per Siswa)</button>
    </li>
</ul>

<div class="tab-content" id="tagihanTabContent">
    <!-- PANEL MASSAL / BULK (PER KELAS) -->
    <div class="tab-pane fade show active" id="bulk-pane" role="tabpanel" aria-labelledby="bulk-tab">
        <div class="card shadow-sm border-0" style="max-width: 600px;">
            <div class="card-header bg-primary text-white py-3">
                <h6 class="m-0 fw-bold">Generate Tagihan Kelas Massal</h6>
            </div>
            <div class="card-body p-4">
                <form action="/admin/tagihan/store-bulk" method="POST">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih Kelas</label>
                        <select name="id_kelas" class="form-select" required>
                            <option value="">-- Pilih Kelas --</option>
                            <?php foreach ($kelas as $k): ?>
                                <option value="<?= $k['id_kelas'] ?>"><?= esc($k['nama_kelas']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih Tahun Pelajaran</label>
                        <select name="id_tahun" class="form-select" required>
                            <option value="">-- Pilih Tahun Pelajaran --</option>
                            <?php foreach ($tahun_pelajaran as $tp): ?>
                                <option value="<?= $tp['id_tahun'] ?>" <?= $tp['status'] === 'Aktif' ? 'selected' : '' ?>>
                                    <?= esc($tp['tahun_akademik']) ?> (<?= esc($tp['semester']) ?>) <?= $tp['status'] === 'Aktif' ? '- [Aktif]' : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih Bulan</label>
                        <select name="bulan" class="form-select" required>
                            <option value="">-- Pilih Bulan --</option>
                            <?php foreach ($bulan_list as $b): ?>
                                <option value="<?= $b ?>"><?= $b ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nominal Tagihan SPP (Rp)</label>
                        <input type="number" name="nominal" class="form-control" placeholder="Contoh: 250000" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Generate Tagihan Kelas</button>
                </form>
            </div>
        </div>
    </div>

    <!-- PANEL INDIVIDU (PER SISWA) -->
    <div class="tab-pane fade" id="individual-pane" role="tabpanel" aria-labelledby="individual-tab">
        <div class="card shadow-sm border-0" style="max-width: 600px;">
            <div class="card-header bg-success text-white py-3">
                <h6 class="m-0 fw-bold">Buat Tagihan Khusus Siswa</h6>
            </div>
            <div class="card-body p-4">
                <form action="/admin/tagihan/store-individual" method="POST">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih Siswa</label>
                        <select name="nis" class="form-select" required>
                            <option value="">-- Pilih Siswa --</option>
                            <?php foreach ($siswa as $s): ?>
                                <option value="<?= $s['nis'] ?>"><?= esc($s['nis']) ?> - <?= esc($s['nama_siswa']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih Tahun Pelajaran</label>
                        <select name="id_tahun" class="form-select" required>
                            <option value="">-- Pilih Tahun Pelajaran --</option>
                            <?php foreach ($tahun_pelajaran as $tp): ?>
                                <option value="<?= $tp['id_tahun'] ?>" <?= $tp['status'] === 'Aktif' ? 'selected' : '' ?>>
                                    <?= esc($tp['tahun_akademik']) ?> (<?= esc($tp['semester']) ?>) <?= $tp['status'] === 'Aktif' ? '- [Aktif]' : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih Bulan</label>
                        <select name="bulan" class="form-select" required>
                            <option value="">-- Pilih Bulan --</option>
                            <?php foreach ($bulan_list as $b): ?>
                                <option value="<?= $b ?>"><?= $b ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nominal Tagihan SPP (Rp)</label>
                        <input type="number" name="nominal" class="form-control" placeholder="Contoh: 250000" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100 py-2 fw-bold text-white">Buat Tagihan Individu</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>