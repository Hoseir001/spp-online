<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tagihan SPP Anak - Wali Murid</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/dist/tabler-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="<?= $clientKey ?>"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f0f2f7; min-height: 100vh; }

        /* ── Navbar ── */
        .top-navbar {
            background: #0f1117;
            border-bottom: 1px solid rgba(255,255,255,.07);
            padding: 0 32px;
            height: 62px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .navbar-brand-area { display: flex; align-items: center; gap: 10px; }
        .navbar-icon {
            width: 32px; height: 32px;
            background: linear-gradient(135deg, #6366f1, #818cf8);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 15px; color: #fff;
            box-shadow: 0 0 14px rgba(99,102,241,.4);
        }
        .navbar-title { font-size: 14px; font-weight: 700; color: #fff; letter-spacing: .3px; }

        .navbar-right { display: flex; align-items: center; gap: 8px; }
        .child-label {
            font-size: 12px; color: rgba(255,255,255,.4);
            padding: 0 14px;
            border-right: 1px solid rgba(255,255,255,.08);
            margin-right: 4px;
        }
        .child-label strong { color: rgba(255,255,255,.8); font-weight: 600; }

        .nav-btn {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 6px 13px; border-radius: 7px;
            font-size: 12px; font-weight: 600;
            text-decoration: none; cursor: pointer; border: none; background: none;
            transition: background .15s, color .15s;
        }
        .nav-btn i { font-size: 14px; }
        .nav-btn-ghost { color: rgba(255,255,255,.5); }
        .nav-btn-ghost:hover { background: rgba(255,255,255,.07); color: rgba(255,255,255,.85); }
        .nav-btn-active { color: #a5b4fc; background: rgba(99,102,241,.15); }
        .nav-btn-active:hover { background: rgba(99,102,241,.25); color: #c7d2fe; }
        .nav-btn-danger { color: rgba(248,113,113,.65); }
        .nav-btn-danger:hover { background: rgba(248,113,113,.1); color: #f87171; }

        /* ── Page body ── */
        .page-body { max-width: 960px; margin: 36px auto; padding: 0 24px; }

        .page-header { margin-bottom: 24px; }
        .page-header h4 { font-size: 18px; font-weight: 700; color: #0f172a; margin: 0 0 4px; }
        .page-header p { font-size: 13px; color: #64748b; margin: 0; }

        /* ── Card ── */
        .main-card {
            background: #fff;
            border-radius: 14px;
            border: 1px solid rgba(0,0,0,.07);
            overflow: hidden;
        }
        .card-head {
            padding: 18px 24px;
            border-bottom: 1px solid rgba(0,0,0,.06);
            display: flex; align-items: center; justify-content: space-between;
        }
        .card-head-title { font-size: 14px; font-weight: 700; color: #0f172a; }

        /* ── Table ── */
        .main-table { width: 100%; border-collapse: collapse; }
        .main-table thead tr { background: #f8fafc; }
        .main-table th {
            padding: 11px 18px;
            font-size: 11px; font-weight: 700;
            text-transform: uppercase; letter-spacing: .7px;
            color: #94a3b8;
            border-bottom: 1px solid rgba(0,0,0,.06);
            white-space: nowrap;
        }
        .main-table td {
            padding: 14px 18px;
            font-size: 13.5px; color: #334155;
            border-bottom: 1px solid rgba(0,0,0,.04);
            vertical-align: middle;
        }
        .main-table tbody tr:last-child td { border-bottom: none; }
        .main-table tbody tr:hover td { background: #f8fafc; }

        .td-month { font-weight: 700; color: #0f172a; }
        .td-nominal { font-weight: 700; color: #6366f1; }
        .td-muted { color: #94a3b8; font-size: 13px; }
        .td-empty { text-align: center; padding: 48px 18px; color: #94a3b8; font-size: 13.5px; }

        /* ── Badges ── */
        .badge-lunas {
            display: inline-flex; align-items: center; gap: 4px;
            background: rgba(34,197,94,.1); color: #16a34a;
            font-size: 11.5px; font-weight: 700;
            padding: 4px 10px; border-radius: 20px;
        }
        .badge-belum {
            display: inline-flex; align-items: center; gap: 4px;
            background: rgba(239,68,68,.1); color: #dc2626;
            font-size: 11.5px; font-weight: 700;
            padding: 4px 10px; border-radius: 20px;
        }

        /* ── Pay button ── */
        .btn-bayar {
            display: inline-flex; align-items: center; gap: 6px;
            background: linear-gradient(135deg, #6366f1, #818cf8);
            color: #fff; border: none;
            padding: 7px 16px; border-radius: 8px;
            font-size: 12.5px; font-weight: 600;
            cursor: pointer;
            transition: opacity .15s, transform .1s;
            box-shadow: 0 2px 10px rgba(99,102,241,.3);
        }
        .btn-bayar:hover { opacity: .88; }
        .btn-bayar:active { transform: scale(.97); }
        .btn-bayar:disabled { opacity: .5; cursor: not-allowed; }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="top-navbar">
    <div class="navbar-brand-area">
        <div class="navbar-icon"><i class="ti ti-school" aria-hidden="true"></i></div>
        <span class="navbar-title">Sistem SPP Online</span>
    </div>
    <div class="navbar-right">
        <span class="child-label">Siswa: <strong><?= esc(session()->get('active_child_nama')) ?></strong></span>
        <a href="/wali/pilih-anak" class="nav-btn nav-btn-ghost"><i class="ti ti-switch-horizontal"></i> Ganti Anak</a>
        <a href="/wali/tagihan" class="nav-btn nav-btn-active"><i class="ti ti-receipt"></i> Tagihan</a>
        <a href="/wali/riwayat" class="nav-btn nav-btn-ghost"><i class="ti ti-history"></i> Riwayat</a>
        <a href="/logout" class="nav-btn nav-btn-danger"><i class="ti ti-logout"></i> Keluar</a>
    </div>
</nav>

<!-- Page Body -->
<div class="page-body">
    <div class="page-header">
        <h4>Tagihan Pembayaran SPP</h4>
        <p>Daftar tagihan SPP untuk anak Anda. Klik "Bayar Sekarang" untuk melakukan pembayaran.</p>
    </div>

    <div class="main-card">
        <div class="card-head">
            <span class="card-head-title"><i class="ti ti-list-check" style="font-size:16px; vertical-align:-2px; margin-right:6px; color:#6366f1"></i>Daftar Tagihan</span>
        </div>
        <div style="overflow-x:auto;">
            <table class="main-table">
                <thead>
                    <tr>
                        <th>Bulan Tagihan</th>
                        <th>Tahun Pelajaran</th>
                        <th>Nominal</th>
                        <th style="text-align:center">Status</th>
                        <th style="text-align:center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($tagihan)): ?>
                        <tr><td colspan="5" class="td-empty"><i class="ti ti-inbox" style="font-size:28px; display:block; margin:0 auto 8px; opacity:.35"></i>Belum ada tagihan SPP untuk anak Anda.</td></tr>
                    <?php else: ?>
                        <?php foreach ($tagihan as $t): ?>
                        <tr>
                            <td class="td-month"><?= esc($t['bulan']) ?></td>
                            <td><?= esc($t['tahun_akademik']) ?> <span class="td-muted">(<?= esc($t['semester']) ?>)</span></td>
                            <td class="td-nominal">Rp <?= number_format($t['nominal'], 0, ',', '.') ?></td>
                            <td style="text-align:center">
                                <?php if ($t['status_tagihan'] === 'Lunas'): ?>
                                    <span class="badge-lunas"><i class="ti ti-circle-check" style="font-size:13px"></i> Lunas</span>
                                <?php else: ?>
                                    <span class="badge-belum"><i class="ti ti-clock" style="font-size:13px"></i> Belum Bayar</span>
                                <?php endif; ?>
                            </td>
                            <td style="text-align:center">
                                <?php if ($t['status_tagihan'] === 'Belum_bayar'): ?>
                                    <button class="btn-bayar btn-bayar-action" data-id="<?= $t['id_tagihan'] ?>">
                                        <i class="ti ti-credit-card" style="font-size:14px"></i> Bayar Sekarang
                                    </button>
                                <?php else: ?>
                                    <span class="td-muted"><i class="ti ti-circle-check" style="font-size:14px; vertical-align:-2px; color:#22c55e"></i> Lunas</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('.btn-bayar-action').click(function() {
            var id_tagihan = $(this).data('id');
            var button = $(this);
            button.prop('disabled', true).html('<i class="ti ti-loader" style="font-size:14px"></i> Memproses...');

            $.ajax({
                url: '/wali/bayar/token',
                type: 'POST',
                data: {
                    id_tagihan: id_tagihan,
                    "<?= csrf_token() ?>": "<?= csrf_hash() ?>"
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        window.snap.pay(response.token, {
                            onSuccess: function(result) {
                                alert("Pembayaran berhasil!");
                                location.reload();
                            },
                            onPending: function(result) {
                                alert("Menunggu pembayaran Anda.");
                                location.reload();
                            },
                            onError: function(result) {
                                alert("Pembayaran gagal!");
                                location.reload();
                            },
                            onClose: function() {
                                button.prop('disabled', false).html('<i class="ti ti-credit-card" style="font-size:14px"></i> Bayar Sekarang');
                            }
                        });
                    } else {
                        alert("Gagal memproses pembayaran: " + response.message);
                        button.prop('disabled', false).html('<i class="ti ti-credit-card" style="font-size:14px"></i> Bayar Sekarang');
                    }
                },
                error: function() {
                    alert("Terjadi kesalahan koneksi server.");
                    button.prop('disabled', false).html('<i class="ti ti-credit-card" style="font-size:14px"></i> Bayar Sekarang');
                }
            });
        });
    });
</script>
</body>
</html>