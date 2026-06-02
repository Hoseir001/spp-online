<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?> - Admin SPP Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/dist/tabler-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f0f2f7;
        }

        /* ── Sidebar ── */
        .sidebar {
            min-width: 260px;
            max-width: 260px;
            min-height: 100vh;
            background: #0f1117;
            display: flex;
            flex-direction: column;
            position: relative;
            overflow: hidden;
        }

        /* subtle grid texture */
        .sidebar::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(99,102,241,.06) 1px, transparent 1px),
                linear-gradient(90deg, rgba(99,102,241,.06) 1px, transparent 1px);
            background-size: 28px 28px;
            pointer-events: none;
        }

        /* top glow accent */
        .sidebar::after {
            content: '';
            position: absolute;
            top: -60px;
            left: 50%;
            transform: translateX(-50%);
            width: 180px;
            height: 180px;
            background: radial-gradient(circle, rgba(99,102,241,.35) 0%, transparent 70%);
            pointer-events: none;
        }

        /* ── Brand ── */
        .sidebar-brand {
            position: relative;
            z-index: 1;
            padding: 28px 24px 24px;
            border-bottom: 1px solid rgba(255,255,255,.06);
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 4px;
        }

        .brand-icon {
            width: 34px;
            height: 34px;
            background: linear-gradient(135deg, #6366f1, #818cf8);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            color: #fff;
            flex-shrink: 0;
            box-shadow: 0 0 18px rgba(99,102,241,.4);
        }

        .brand-title {
            font-size: 15px;
            font-weight: 700;
            color: #fff;
            letter-spacing: .5px;
        }

        .brand-subtitle {
            font-size: 11px;
            color: rgba(255,255,255,.35);
            font-weight: 500;
            letter-spacing: .3px;
            padding-left: 44px;
        }

        /* ── Nav ── */
        .sidebar-nav {
            position: relative;
            z-index: 1;
            flex: 1;
            padding: 16px 12px;
        }

        .nav-section-label {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: rgba(255,255,255,.25);
            padding: 12px 12px 6px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 8px;
            color: rgba(255,255,255,.5);
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 500;
            transition: background .18s ease, color .18s ease, box-shadow .18s ease;
            position: relative;
            margin-bottom: 2px;
        }

        .nav-item i {
            font-size: 17px;
            flex-shrink: 0;
            transition: color .18s ease;
        }

        .nav-item:hover {
            background: rgba(255,255,255,.06);
            color: rgba(255,255,255,.85);
        }

        .nav-item.active {
            background: rgba(99,102,241,.18);
            color: #a5b4fc;
            box-shadow: inset 3px 0 0 #6366f1;
        }

        .nav-item.active i {
            color: #818cf8;
        }

        /* ── Divider ── */
        .nav-divider {
            height: 1px;
            background: rgba(255,255,255,.06);
            margin: 10px 12px;
        }

        /* ── Logout ── */
        .nav-item.logout {
            color: rgba(248,113,113,.55);
            margin-top: 4px;
        }

        .nav-item.logout:hover {
            background: rgba(248,113,113,.1);
            color: #f87171;
        }

        /* ── User footer ── */
        .sidebar-footer {
            position: relative;
            z-index: 1;
            padding: 14px 16px;
            border-top: 1px solid rgba(255,255,255,.06);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366f1, #818cf8);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
            color: #fff;
            flex-shrink: 0;
        }

        .user-info-name {
            font-size: 12.5px;
            font-weight: 600;
            color: rgba(255,255,255,.75);
        }

        .user-info-role {
            font-size: 10.5px;
            color: rgba(255,255,255,.3);
        }

        /* ── Content area ── */
        .content-area {
            flex-grow: 1;
            padding: 28px 32px;
            background-color: #f0f2f7;
            min-height: 100vh;
        }

        /* ── Topbar ── */
        .topbar {
            background: #fff;
            border: 1px solid rgba(0,0,0,.07);
            border-radius: 12px;
            padding: 14px 22px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .topbar-welcome {
            font-size: 14px;
            color: #64748b;
            font-weight: 400;
        }

        .topbar-welcome strong {
            color: #0f172a;
            font-weight: 600;
        }

        .topbar-badge {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 600;
            color: #6366f1;
            background: rgba(99,102,241,.08);
            padding: 5px 12px;
            border-radius: 20px;
        }

        /* ── Alerts ── */
        .alert {
            border-radius: 10px;
            font-size: 13.5px;
            border: none;
            font-weight: 500;
        }
    </style>
</head>
<body>
<div class="d-flex">

    <!-- Sidebar -->
    <div class="sidebar">

        <!-- Brand -->
        <div class="sidebar-brand">
            <div class="brand-logo">
                <div class="brand-icon">
                    <i class="ti ti-school" aria-hidden="true"></i>
                </div>
                <span class="brand-title">SPP ADMIN</span>
            </div>
            <div class="brand-subtitle">Panel Bendahara</div>
        </div>

        <!-- Nav -->
        <div class="sidebar-nav">

            <a href="/dashboard/admin" class="nav-item <?= (uri_string() == 'dashboard/admin') ? 'active' : '' ?>">
                <i class="ti ti-layout-dashboard" aria-hidden="true"></i>
                Dashboard
            </a>

            <div class="nav-divider"></div>
            <div class="nav-section-label">Data Master</div>

            <a href="/admin/tahun-pelajaran" class="nav-item <?= (uri_string() == 'admin/tahun-pelajaran') ? 'active' : '' ?>">
                <i class="ti ti-calendar-stats" aria-hidden="true"></i>
                Tahun Pelajaran
            </a>

            <a href="/admin/siswa" class="nav-item <?= (uri_string() == 'admin/siswa' || strpos(uri_string(), 'admin/siswa/') === 0) ? 'active' : '' ?>">
                <i class="ti ti-users" aria-hidden="true"></i>
                Data Siswa
            </a>

            <a href="/admin/kelas" class="nav-item <?= (uri_string() == 'admin/kelas') ? 'active' : '' ?>">
                <i class="ti ti-building-community" aria-hidden="true"></i>
                Kelas &amp; Ruangan
            </a>

            <a href="/admin/distribusi" class="nav-item <?= (uri_string() == 'admin/distribusi') ? 'active' : '' ?>">
                <i class="ti ti-git-branch" aria-hidden="true"></i>
                Distribusi Kelas
            </a>

            <div class="nav-divider"></div>
            <div class="nav-section-label">Transaksi Keuangan</div>

                <a href="/admin/tagihan" class="nav-item <?= (uri_string() == 'admin/tagihan' || strpos(uri_string(), 'admin/tagihan/') === 0) ? 'active' : '' ?>">
                    <i class="ti ti-receipt" aria-hidden="true"></i>
                    Tagihan SPP
                </a>

                <a href="/admin/monitoring" class="nav-item <?= (uri_string() == 'admin/monitoring') ? 'active' : '' ?>">
                    <i class="ti ti-activity" aria-hidden="true"></i>
                    Monitor Transaksi
                </a>

                <a href="/admin/laporan" class="nav-item <?= (uri_string() == 'admin/laporan') ? 'active' : '' ?>">
                    <i class="ti ti-chart-bar" aria-hidden="true"></i>
                    Laporan Keuangan
                </a>

            <div class="nav-divider"></div>

            <a href="/logout" class="nav-item logout">
                <i class="ti ti-logout" aria-hidden="true"></i>
                Logout
            </a>

        </div>

        <!-- Footer -->
        <div class="sidebar-footer">
            <div class="user-avatar">
                <?= strtoupper(substr(session()->get('username'), 0, 2)) ?>
            </div>
            <div>
                <div class="user-info-name"><?= esc(session()->get('username')) ?></div>
                <div class="user-info-role">Bendahara</div>
            </div>
        </div>

    </div>

    <!-- Main Content Area -->
    <div class="content-area">

        <!-- Topbar -->
        <div class="topbar">
            <span class="topbar-welcome">
                Selamat Datang, <strong><?= esc(session()->get('username')) ?></strong>
            </span>
            <div class="topbar-badge">
                <i class="ti ti-shield-check" aria-hidden="true"></i>
                Admin
            </div>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>