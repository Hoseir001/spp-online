<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; line-height: 1.4; color: #333; }
        .header { text-align: center; border-bottom: 2px double #333; padding-bottom: 8px; margin-bottom: 15px; }
        .title { font-size: 16px; font-weight: bold; margin: 0; }
        .subtitle { font-size: 10px; margin: 2px 0 0 0; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        td { padding: 5px 0; vertical-align: top; }
        .label { width: 30%; color: #666; }
        .value { width: 70%; font-weight: bold; }
        .amount-box { background-color: #f2f2f2; border: 1px solid #ddd; padding: 10px; text-align: center; font-size: 14px; font-weight: bold; margin-bottom: 20px; }
        .footer { margin-top: 30px; text-align: right; font-size: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">SDS MUHAMMADIYAH SOEKARNO HATTA</div>
        <div class="subtitle">Kuitansi Pembayaran SPP Online Resmi (Real-Time Gateway)</div>
    </div>

    <p style="text-align: center; font-size: 13px; font-weight: bold; margin-top: 0;">BUKTI PEMBAYARAN SPP</p>

    <table>
        <tr>
            <td class="label">ID Transaksi (Midtrans)</td>
            <td class="value">: <?= esc($pembayaran['id_bayar']) ?></td>
        </tr>
        <tr>
            <td class="label">NIS / Nama Siswa</td>
            <td class="value">: <?= esc($pembayaran['nis']) ?> / <?= esc($pembayaran['nama_siswa']) ?></td>
        </tr>
        <tr>
            <td class="label">Pembayaran SPP Bulan</td>
            <td class="value">: <?= esc($pembayaran['bulan']) ?> (<?= esc($pembayaran['tahun_akademik']) ?>)</td>
        </tr>
        <tr>
            <td class="label">Tanggal / Jam Bayar</td>
            <td class="value">: <?= date('d F Y - H:i', strtotime($pembayaran['tgl_bayar'])) ?> WIB</td>
        </tr>
        <tr>
            <td class="label">Metode Pembayaran</td>
            <td class="value">: <?= esc(strtoupper($pembayaran['metode'])) ?></td>
        </tr>
    </table>

    <div class="amount-box">
        TOTAL BAYAR: Rp <?= number_format($pembayaran['nominal'], 0, ',', '.') ?> (LUNAS)
    </div>

    <div class="footer">
        Dicetak otomatis melalui Sistem SPP Online Sekolah pada <?= date('d/m/Y H:i') ?> WIB.<br>
        *Simpan bukti pembayaran digital ini sebagai dokumen sah pembayaran Anda.
    </div>
</body>
</html>