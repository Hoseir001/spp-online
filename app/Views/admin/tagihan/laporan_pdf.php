<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; line-height: 1.4; color: #333; }
        .header { text-align: center; border-bottom: 3px double #333; padding-bottom: 10px; margin-bottom: 20px; }
        .title { font-size: 18px; font-weight: bold; margin: 0; }
        .subtitle { font-size: 10px; color: #555; margin-top: 3px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { background-color: #f2f2f2; border: 1px solid #ddd; padding: 8px; text-align: left; font-weight: bold; }
        td { border: 1px solid #ddd; padding: 8px; }
        .total-row { font-weight: bold; background-color: #f9f9f9; }
        .footer { margin-top: 40px; text-align: right; font-size: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">SDS MUHAMMADIYAH SOEKARNO HATTA</div>
        <div class="subtitle">Laporan Keuangan Pembayaran Uang Sekolah (SPP) Online Resmi</div>
    </div>

    <p style="text-align: center; font-size: 14px; font-weight: bold; margin-top: 0;">REKAPITULASI LAPORAN TRANSAKSI SPP</p>
    <p style="text-align: center; font-size: 11px; margin-top: -10px; color: #555;">Periode: <?= date('d M Y', strtotime($tgl_mulai)) ?> s/d <?= date('d M Y', strtotime($tgl_selesai)) ?></p>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th>Order ID</th>
                <th>Tanggal Bayar</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Bulan SPP</th>
                <th>Nominal</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; $total = 0; ?>
            <?php if (empty($laporan)): ?>
                <tr>
                    <td colspan="7" style="text-align: center; color: #777;">Tidak ada transaksi terekam pada rentang tanggal ini.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($laporan as $l): ?>
                <tr>
                    <td style="text-align: center;"><?= $no++ ?></td>
                    <td><?= esc($l['id_bayar']) ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($l['tgl_bayar'])) ?> WIB</td>
                    <td><?= esc($l['nama_siswa']) ?></td>
                    <td><?= esc($l['nama_kelas'] ?: '-') ?></td>
                    <td><?= esc($l['bulan']) ?></td>
                    <td>Rp <?= number_format($l['nominal'], 0, ',', '.') ?></td>
                </tr>
                <?php $total += $l['nominal']; ?>
                <?php endforeach; ?>
                <tr class="total-row">
                    <td colspan="6" style="text-align: right; padding-right: 15px;">TOTAL PENDAPATAN SPP:</td>
                    <td>Rp <?= number_format($total, 0, ',', '.') ?></td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="footer">
        Dicetak otomatis secara aman oleh sistem pada tanggal <?= date('d F Y H:i') ?> WIB.<br>
        Bendahara Keuangan Sekolah
    </div>
</body>
</html>