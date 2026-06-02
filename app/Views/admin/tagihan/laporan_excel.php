<?php
// Trik mengelabui Excel agar membaca file HTML table sebagai format spreadsheet murni
?>
<table border="1">
    <thead>
        <tr>
            <th colspan="7" style="font-weight: bold; font-size: 14px; text-align: center;">SDS MUHAMMADIYAH SOEKARNO HATTA</th>
        </tr>
        <tr>
            <th colspan="7" style="font-weight: bold; font-size: 12px; text-align: center;">LAPORAN REKAPITULASI TRANSAKSI SPP ONLINE</th>
        </tr>
        <tr>
            <th colspan="7" style="text-align: center;">Periode: <?= $tgl_mulai ?> s/d <?= $tgl_selesai ?></th>
        </tr>
        <tr></tr> <!-- Baris kosong -->
        <tr style="background-color: #f2f2f2; font-weight: bold;">
            <th>No</th>
            <th>Order ID</th>
            <th>Tanggal Bayar</th>
            <th>Nama Siswa (NIS)</th>
            <th>Kelas</th>
            <th>Bulan SPP</th>
            <th>Nominal</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; $total = 0; ?>
        <?php foreach ($laporan as $l): ?>
        <tr>
            <td style="text-align: center;"><?= $no++ ?></td>
            <td>'<?= esc($l['id_bayar']) ?></td> <!-- Kutip ' mencegah excel mendeteksi string panjang sebagai eksponen -->
            <td><?= esc($l['tgl_bayar']) ?></td>
            <td><?= esc($l['nama_siswa']) ?> (<?= esc($l['nis']) ?>)</td>
            <td><?= esc($l['nama_kelas'] ?: '-') ?></td>
            <td><?= esc($l['bulan']) ?></td>
            <td style="text-align: right;"><?= $l['nominal'] ?></td>
        </tr>
        <?php $total += $l['nominal']; ?>
        <?php endforeach; ?>
        <tr style="font-weight: bold; background-color: #e9e9e9;">
            <td colspan="6" style="text-align: right;">TOTAL PENDAPATAN:</td>
            <td style="text-align: right;"><?= $total ?></td>
        </tr>
    </tbody>
</table>