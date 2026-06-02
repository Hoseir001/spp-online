<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<!-- Tab Navigasi -->
<ul class="nav nav-tabs mb-4" id="kelasTab" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active fw-bold" id="kelas-tab" data-bs-toggle="tab" data-bs-target="#kelas-pane" type="button" role="tab" aria-controls="kelas-pane" aria-selected="true">Manajemen Kelas</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link fw-bold" id="ruang-tab" data-bs-toggle="tab" data-bs-target="#ruang-pane" type="button" role="tab" aria-controls="ruang-pane" aria-selected="false">Manajemen Ruang Kelas</button>
    </li>
</ul>

<div class="tab-content" id="kelasTabContent">
    <!-- PANEL KELAS -->
    <div class="tab-pane fade show active" id="kelas-pane" role="tabpanel" aria-labelledby="kelas-tab">
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white py-3"><h6 class="m-0 fw-bold">Tambah Kelas</h6></div>
                    <div class="card-body">
                        <form action="/admin/kelas/store" method="POST">
                            <?= csrf_field() ?>
                            <div class="mb-3">
                                <label class="form-label">Nama Kelas</label>
                                <input type="text" name="nama_kelas" class="form-control" placeholder="Contoh: Kelas I-A" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Kapasitas</label>
                                <input type="number" name="kapasitas" class="form-control" placeholder="Contoh: 30" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Ruang Kelas Fisik</label>
                                <select name="id_ruangan" class="form-select">
                                    <option value="">-- Pilih Ruangan --</option>
                                    <?php foreach ($ruang_kelas as $rk): ?>
                                        <option value="<?= $rk['id_ruang'] ?>"><?= esc($rk['nama_ruangan']) ?> (<?= esc($rk['gedung']) ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Simpan Kelas</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3"><h6 class="m-0 fw-bold text-dark">Daftar Kelas</h6></div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="px-4">Nama Kelas</th>
                                        <th>Kapasitas</th>
                                        <th>Lokasi Ruangan</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(empty($kelas)): ?>
                                        <tr><td colspan="4" class="text-center py-4 text-muted">Belum ada kelas yang dibuat.</td></tr>
                                    <?php else: ?>
                                        <?php foreach ($kelas as $k): ?>
                                        <tr>
                                            <td class="px-4 fw-medium"><?= esc($k['nama_kelas']) ?></td>
                                            <td><?= esc($k['kapasitas']) ?> Siswa</td>
                                            <td><?= esc($k['nama_ruangan'] ? $k['nama_ruangan'] . ' - ' . $k['gedung'] : 'Belum ditentukan') ?></td>
                                            <td class="text-center">
                                                <a href="/admin/kelas/delete/<?= $k['id_kelas'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus kelas ini?')">Hapus</a>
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
        </div>
    </div>

    <!-- PANEL RUANGAN -->
    <div class="tab-pane fade" id="ruang-pane" role="tabpanel" aria-labelledby="ruang-tab">
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-secondary text-white py-3"><h6 class="m-0 fw-bold">Tambah Ruang Fisik</h6></div>
                    <div class="card-body">
                        <form action="/admin/ruang/store" method="POST">
                            <?= csrf_field() ?>
                            <div class="mb-3">
                                <label class="form-label">Nama Ruangan</label>
                                <input type="text" name="nama_ruangan" class="form-control" placeholder="Contoh: Ruang 1A" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nama Gedung</label>
                                <input type="text" name="gedung" class="form-control" placeholder="Contoh: Gedung Al-Azhar" required>
                            </div>
                            <button type="submit" class="btn btn-secondary w-100">Simpan Ruangan</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3"><h6 class="m-0 fw-bold text-dark">Daftar Ruang Kelas</h6></div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="px-4">Nama Ruangan</th>
                                        <th>Nama Gedung</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(empty($ruang_kelas)): ?>
                                        <tr><td colspan="3" class="text-center py-4 text-muted">Belum ada ruang fisik kelas.</td></tr>
                                    <?php else: ?>
                                        <?php foreach ($ruang_kelas as $rk): ?>
                                        <tr>
                                            <td class="px-4 fw-medium"><?= esc($rk['nama_ruangan']) ?></td>
                                            <td><?= esc($rk['gedung']) ?></td>
                                            <td class="text-center">
                                                <a href="/admin/ruang/delete/<?= $rk['id_ruang'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus ruangan ini? Semua hubungan kelas yang merujuk ruangan ini akan diatur menjadi Kosong.')">Hapus</a>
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
        </div>
    </div>
</div>
<?= $this->endSection() ?>