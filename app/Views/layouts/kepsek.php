<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?> - Kepala Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/dist/tabler-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body { min-height: 100vh; display: flex; flex-direction: column; font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f0f2f7; }

        .sidebar { min-width: 260px; max-width: 260px; min-height: 100vh; background: #0f1117; display: flex; flex-direction: column; position: relative; overflow: hidden; }
        .sidebar::before { content: ''; position: absolute; inset: 0; background-image: linear-gradient(rgba(99,102,241,.06) 1px, transparent 1px), linear-gradient(90deg, rgba(99,102,241,.06) 1px, transparent 1px); background-size: 28px 28px; pointer-events: none; }
        .sidebar::after { content: ''; position: absolute; top: -60px; left: 50%; transform: translateX(-50%); width: 180px; height: 180px; background: radial-gradient(circle, rgba(99,102,241,.35) 0%, transparent 70%); pointer-events: none; }

        .sidebar-brand { position: relative; z-index: 1; padding: 28px 24px 24px; border-bottom: 1px solid rgba(255,255,255,.06); }
        .brand-logo { display: flex; align-items: center; gap: 10px; margin-bottom: 4px; }
        .brand-icon { width: 34px; height: 34px; background: linear-gradient(135deg, #6366f1, #818cf8); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 17px; color: #fff; flex-shrink: 0; box-shadow: 0 0 18px rgba(99,102,241,.4); }
        .brand-title { font-size: 15px; font-weight: 700; color: #fff; letter-spacing: .5px; }
        .brand-subtitle { font-size: 11px; color: rgba(255,255,255,.35); font-weight: 500; letter-spacing: .3px; padding-left: 44px; }

        .sidebar-nav { position: relative; z-index: 1; flex: 1; padding: 16px 12px; }
        .nav-item { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 8px; color: rgba(255,255,255,.5); text-decoration: none; font-size: 13.5px; font-weight: 500; transition: background .18s ease, color .18s ease; margin-bottom: 2px; }
        .nav-item i { font-size: 17px; flex-shrink: 0; }
        .nav-item:hover { background: rgba(255,255,255,.06); color: rgba(255,255,255,.85); }
        .nav-item.active { background: rgba(99,102,241,.18); color: #a5b4fc; box-shadow: inset 3px 0 0 #6366f1; }
        .nav-item.active i { color: #818cf8; }
        .nav-item.logout { color: rgba(248,113,113,.55); margin-top: 4px; }
        .nav-item.logout:hover { background: rgba(248,113,113,.1); color: #f87171; }
        .nav-divider { height: 1px; background: rgba(255,255,255,.06); margin: 10px 12px; }

        .sidebar-footer { position: relative; z-index: 1; padding: 14px 16px; border-top: 1px solid rgba(255,255,255,.06); display: flex; align-items: center; gap: 10px; }
        .user-avatar { width: 30px; height: 30px; border-radius: 50%; background: linear-gradient(135deg, #6366f1, #818cf8); display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700; color: #fff; flex-shrink: 0; }
        .user-info-name { font-size: 12.5px; font-weight: 600; color: rgba(255,255,255,.75); }
        .user-info-role { font-size: 10.5px; color: rgba(255,255,255,.3); }

        .content-area { flex-grow: 1; padding: 28px 32px; background-color: #f0f2f7; min-height: 100vh; }
        .topbar { background: #fff; border: 1px solid rgba(0,0,0,.07); border-radius: 12px; padding: 14px 22px; margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; }
        .topbar-welcome { font-size: 14px; color: #64748b; }
        .topbar-welcome strong { color: #0f172a; font-weight: 600; }
        .topbar-badge { display: flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 600; color: #6366f1; background: rgba(99,102,241,.08); padding: 5px 12px; border-radius: 20px; }
        .alert { border-radius: 10px; font-size: 13.5px; border: none; font-weight: 500; }
    </style>
</head>
<body>
<div class="d-flex">

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-brand">
            <div class="brand-logo">
                <div class="brand-icon"><i class="ti ti-presentation-analytics" aria-hidden="true"></i></div>
                <span class="brand-title">MONITOR SPP</span>
            </div>
            <div class="brand-subtitle">Panel Kepala Sekolah</div>
        </div>

        <div class="sidebar-nav">
            <a href="/dashboard/kepsek" class="nav-item <?= (uri_string() == 'dashboard/kepsek') ? 'active' : '' ?>">
                <i class="ti ti-layout-dashboard" aria-hidden="true"></i>
                Dashboard Real-Time
            </a>
            <a href="/kepsek/arsip" class="nav-item <?= (uri_string() == 'kepsek/arsip') ? 'active' : '' ?>">
                <i class="ti ti-archive" aria-hidden="true"></i>
                Arsip Laporan Bulanan
            </a>
            <div class="nav-divider"></div>
            <a href="/logout" class="nav-item logout">
                <i class="ti ti-logout" aria-hidden="true"></i>
                Logout
            </a>
        </div>

        <div class="sidebar-footer">
            <div class="user-avatar">KS</div>
            <div>
                <div class="user-info-name"><?= esc(session()->get('username')) ?></div>
                <div class="user-info-role">Kepala Sekolah</div>
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="content-area">
        <div class="topbar">
            <span class="topbar-welcome">Status Login: <strong>Kepala Sekolah</strong></span>
            <div class="topbar-badge">
                <i class="ti ti-eye" aria-hidden="true"></i>
                View Only
            </div>
        </div>

        <?= $this->renderSection('content') ?>
    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>