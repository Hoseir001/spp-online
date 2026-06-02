<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<!-- Filter Pemilihan -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-4">
        <form action="/admin/distribusi" method="GET" class="row g-3">
            <div class="col-md-5">
                <label class="form-label fw-bold">1. Pilih Tahun Pelajaran</label>
                <select name="id_tahun" class="form-select" required>
                    <option value="">-- Pilih Tahun Pelajaran --</option>
                    <?php foreach ($tahun_pelajaran as $tp): ?>
                        <option value="<?= $tp['id_tahun'] ?>" <?= $selected_tahun == $tp['id_tahun'] ? 'selected' : '' ?>>
                            <?= esc($tp['tahun_akademik']) ?> (<?= esc($tp['semester']) ?>) 
                            <?= $tp['status'] === 'Aktif' ? '- [Aktif]' : '' ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label fw-bold">2. Pilih Kelas Tujuan</label>
                <select name="id_kelas" class="form-select" required>
                    <option value="">-- Pilih Kelas --</option>
                    <?php foreach ($kelas as $k): ?>
                        <option value="<?= $k['id_kelas'] ?>" <?= $selected_kelas == $k['id_kelas'] ? 'selected' : '' ?>>
                            <?= esc($k['nama_kelas']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100 py-2">Tampilkan Data</button>
            </div>
        </form>
    </div>
</div>

<?php if ($selected_tahun && $selected_kelas): ?>
<div class="row">
    <!-- DAFTAR SISWA TERDISTRIBUSI (KIRI) -->
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 fw-bold text-dark">Siswa di Kelas ini (Total: <?= count($distributed) ?>)</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th class="px-4">NIS</th>
                                <th>Nama Siswa</th>
                                <th>Wali Kelas</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($distributed)): ?>
                                <tr><td colspan="4" class="text-center py-4 text-muted">Belum ada siswa yang dimasukkan ke kelas ini.</td></tr>
                            <?php else: ?>
                                <?php foreach ($distributed as $d): ?>
                                <tr>
                                    <td class="px-4"><?= esc($d['nis']) ?></td>
                                    <td class="fw-semibold"><?= esc($d['nama_siswa']) ?></td>
                                    <td class="small text-muted"><?= esc($d['nama_guru'] ?: 'Belum diset') ?></td>
                                    <td class="text-center">
                                        <a href="/admin/distribusi/batal/<?= $d['id_distribusi'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Keluarkan siswa ini dari kelas?')">Keluarkan</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- PROSES DISTRIBUSI MASSAL (KANAN) -->
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 fw-bold text-dark">Siswa Belum Dapat Kelas (Tahun Pelajaran ini)</h6>
            </div>
            <div class="card-body p-0">
                <form action="/admin/distribusi/proses" method="POST" class="h-100 d-flex flex-column justify-content-between">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id_tahun" value="<?= esc($selected_tahun) ?>">
                    <input type="hidden" name="id_kelas" value="<?= esc($selected_kelas) ?>">

                    <div class="table-responsive" style="max-height: 320px; overflow-y: auto;">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th class="px-4 text-center" style="width: 50px;">Pilih</th>
                                    <th>NIS</th>
                                    <th>Nama Siswa</th>
                                    <th>L/P</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($undistributed)): ?>
                                    <tr><td colspan="4" class="text-center py-4 text-muted">Semua siswa sudah mendapatkan kelas untuk tahun pelajaran ini.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($undistributed as $u): ?>
                                    <tr>
                                        <td class="text-center px-4">
                                            <input type="checkbox" name="nis[]" value="<?= $u['nis'] ?>" class="form-check-input">
                                        </td>
                                        <td><?= esc($u['nis']) ?></td>
                                        <td class="fw-semibold"><?= esc($u['nama_siswa']) ?></td>
                                        <td><?= esc($u['jenis_kelamin']) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if (!empty($undistributed)): ?>
                    <div class="p-3 border-top bg-light">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Tentukan Wali Kelas (Guru Pengampu)</label>
                            <select name="id_guru" class="form-select" required>
                                <option value="">-- Pilih Guru Wali Kelas --</option>
                                <?php foreach ($guru as $g): ?>
                                    <option value="<?= $g['id_guru'] ?>"><?= esc($g['nama_guru']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-success w-100 py-2 fw-bold">Distribusikan Siswa Terpilih</button>
                    </div>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
</div>
<?php else: ?>
<div class="card border-0 shadow-sm text-center py-5">
    <div class="card-body">
        <h5 class="text-muted">Silakan pilih Tahun Pelajaran dan Kelas tujuan di atas terlebih dahulu.</h5>
    </div>
</div>
<?php endif; ?>
<?= $this->endSection() ?>