<?php
// Tentukan halaman aktif
$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $page_title ?? 'Dashboard' ?> — FAJAR MOTOR</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,400&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --bg:        #080b11;
    --surface:   #0f1520;
    --surface2:  #141b28;
    --border:    #1c2535;
    --border2:   #243040;
    --accent:    #f97316;
    --accent2:   #fb923c;
    --accentbg:  rgba(249,115,22,.1);
    --text:      #e2e8f0;
    --text2:     #94a3b8;
    --muted:     #4b5563;
    --success:   #10b981;
    --danger:    #ef4444;
    --warning:   #f59e0b;
    --info:      #3b82f6;
    --sidebar-w: 260px;
    --header-h:  64px;
  }

  html, body { height: 100%; }

  body {
    font-family: 'DM Sans', sans-serif;
    background: var(--bg);
    color: var(--text);
    display: flex;
    min-height: 100vh;
  }

  /* ─── SIDEBAR ─── */
  .sidebar {
    width: var(--sidebar-w);
    background: var(--surface);
    border-right: 1px solid var(--border);
    display: flex;
    flex-direction: column;
    position: fixed;
    top: 0; left: 0; bottom: 0;
    z-index: 100;
    overflow-y: auto;
  }

  .sidebar-brand {
    padding: 24px 20px;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    gap: 12px;
  }

  .brand-logo {
    width: 40px; height: 40px;
    background: linear-gradient(135deg, var(--accent), var(--accent2));
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
  }

  .brand-text {
    font-family: 'Syne', sans-serif;
    font-size: 18px;
    font-weight: 800;
    color: var(--text);
    line-height: 1;
  }

  .brand-version {
    font-size: 10px;
    color: var(--muted);
    margin-top: 2px;
  }

  .nav-section {
    padding: 20px 12px 8px;
  }

  .nav-label {
    font-size: 10px;
    font-weight: 600;
    color: var(--muted);
    text-transform: uppercase;
    letter-spacing: .12em;
    padding: 0 8px;
    margin-bottom: 6px;
  }

  .nav-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 12px;
    border-radius: 10px;
    color: var(--text2);
    text-decoration: none;
    font-size: 14px;
    font-weight: 400;
    transition: all .15s;
    margin-bottom: 2px;
  }

  .nav-item:hover {
    background: var(--surface2);
    color: var(--text);
  }

  .nav-item.active {
    background: var(--accentbg);
    color: var(--accent);
    font-weight: 500;
  }

  .nav-item .icon {
    width: 20px;
    text-align: center;
    font-size: 15px;
    flex-shrink: 0;
  }

  .sidebar-footer {
    margin-top: auto;
    padding: 16px 12px;
    border-top: 1px solid var(--border);
  }

  .user-card {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 12px;
    border-radius: 10px;
    background: var(--surface2);
    margin-bottom: 8px;
  }

  .user-avatar {
    width: 34px; height: 34px;
    background: linear-gradient(135deg, var(--accent), #c2410c);
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: 14px;
    font-weight: 700;
    color: #fff;
    flex-shrink: 0;
  }

  .user-name { font-size: 13px; font-weight: 500; }
  .user-role { font-size: 11px; color: var(--muted); }

  .btn-logout {
    display: flex;
    align-items: center;
    gap: 8px;
    width: 100%;
    padding: 10px 12px;
    border-radius: 10px;
    background: none;
    border: 1px solid var(--border);
    color: var(--text2);
    font-family: 'DM Sans', sans-serif;
    font-size: 13px;
    cursor: pointer;
    transition: all .15s;
    text-decoration: none;
    justify-content: center;
  }

  .btn-logout:hover { background: rgba(239,68,68,.1); border-color: rgba(239,68,68,.3); color: #f87171; }

  /* ─── MAIN AREA ─── */
  .main-area {
    margin-left: var(--sidebar-w);
    flex: 1;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
  }

  /* ─── HEADER ─── */
  .topbar {
    height: var(--header-h);
    background: var(--surface);
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 28px;
    position: sticky;
    top: 0;
    z-index: 50;
  }

  .page-breadcrumb {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    color: var(--muted);
  }

  .page-breadcrumb .current {
    color: var(--text);
    font-weight: 500;
  }

  .topbar-actions {
    display: flex;
    align-items: center;
    gap: 16px;
  }

  .topbar-time {
    font-size: 12px;
    color: var(--muted);
  }

  /* ─── PAGE CONTENT ─── */
  .page-content {
    padding: 28px;
    flex: 1;
  }

  .page-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    margin-bottom: 28px;
  }

  .page-title {
    font-family: 'Syne', sans-serif;
    font-size: 24px;
    font-weight: 700;
    color: var(--text);
    margin-bottom: 4px;
  }

  .page-subtitle { font-size: 14px; color: var(--text2); }

  /* ─── CARDS ─── */
  .card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 24px;
    margin-bottom: 20px;
  }

  .card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
  }

  .card-title {
    font-family: 'Syne', sans-serif;
    font-size: 15px;
    font-weight: 600;
    color: var(--text);
  }

  /* ─── STATS ─── */
  .stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 16px;
    margin-bottom: 24px;
  }

  .stat-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 20px;
    position: relative;
    overflow: hidden;
    transition: border-color .2s;
  }

  .stat-card:hover { border-color: var(--border2); }

  .stat-card::before {
    content: '';
    position: absolute;
    top: 0; right: 0;
    width: 80px; height: 80px;
    background: var(--stat-color, var(--accent));
    opacity: .06;
    border-radius: 50%;
    transform: translate(20px, -20px);
  }

  .stat-icon {
    width: 40px; height: 40px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 18px;
    margin-bottom: 14px;
    background: var(--stat-bg, var(--accentbg));
  }

  .stat-value {
    font-family: 'Syne', sans-serif;
    font-size: 26px;
    font-weight: 700;
    color: var(--text);
    margin-bottom: 4px;
  }

  .stat-label { font-size: 13px; color: var(--text2); }
  .stat-badge {
    display: inline-block;
    padding: 2px 8px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 500;
    margin-top: 6px;
  }
  .badge-success { background: rgba(16,185,129,.1); color: #6ee7b7; }
  .badge-warning { background: rgba(245,158,11,.1); color: #fcd34d; }
  .badge-danger  { background: rgba(239,68,68,.1);  color: #fca5a5; }
  .badge-info    { background: rgba(59,130,246,.1);  color: #93c5fd; }

  /* ─── TABLE ─── */
  .table-wrapper { overflow-x: auto; }

  table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13.5px;
  }

  thead th {
    background: var(--surface2);
    color: var(--muted);
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: .08em;
    padding: 12px 16px;
    text-align: left;
    border-bottom: 1px solid var(--border);
    white-space: nowrap;
  }

  tbody tr {
    border-bottom: 1px solid var(--border);
    transition: background .1s;
  }

  tbody tr:hover { background: rgba(255,255,255,.02); }
  tbody tr:last-child { border-bottom: none; }

  td { padding: 13px 16px; color: var(--text2); vertical-align: middle; }
  td strong { color: var(--text); }

  .kode-badge {
    font-family: 'DM Mono', monospace;
    font-size: 11px;
    background: var(--surface2);
    border: 1px solid var(--border);
    border-radius: 6px;
    padding: 3px 8px;
    color: var(--accent);
  }

  /* ─── BUTTONS ─── */
  .btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 9px 18px;
    border-radius: 10px;
    font-family: 'DM Sans', sans-serif;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    border: none;
    transition: all .15s;
    text-decoration: none;
  }

  .btn-primary {
    background: linear-gradient(135deg, var(--accent), var(--accent2));
    color: #fff;
  }
  .btn-primary:hover { opacity: .9; transform: translateY(-1px); box-shadow: 0 6px 18px rgba(249,115,22,.35); }

  .btn-secondary {
    background: var(--surface2);
    border: 1px solid var(--border2);
    color: var(--text2);
  }
  .btn-secondary:hover { border-color: var(--accent); color: var(--accent); }

  .btn-danger {
    background: rgba(239,68,68,.1);
    border: 1px solid rgba(239,68,68,.2);
    color: #fca5a5;
  }
  .btn-danger:hover { background: rgba(239,68,68,.2); }

  .btn-success {
    background: rgba(16,185,129,.1);
    border: 1px solid rgba(16,185,129,.2);
    color: #6ee7b7;
  }
  .btn-success:hover { background: rgba(16,185,129,.2); }

  .btn-sm { padding: 6px 12px; font-size: 12px; border-radius: 8px; }
  .btn-icon { padding: 8px; border-radius: 8px; }

  /* ─── FORM ─── */
  .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
  .form-full { grid-column: 1 / -1; }

  .form-group { display: flex; flex-direction: column; gap: 6px; }

  .form-label {
    font-size: 12px;
    font-weight: 500;
    color: var(--text2);
    text-transform: uppercase;
    letter-spacing: .07em;
  }

  .form-control {
    background: rgba(255,255,255,.04);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 11px 14px;
    color: var(--text);
    font-family: 'DM Sans', sans-serif;
    font-size: 14px;
    transition: all .15s;
    outline: none;
    width: 100%;
  }

  .form-control:focus {
    border-color: var(--accent);
    background: rgba(249,115,22,.04);
    box-shadow: 0 0 0 3px rgba(249,115,22,.1);
  }

  .form-control::placeholder { color: var(--muted); }

  select.form-control { cursor: pointer; }

  /* ─── ALERTS ─── */
  .alert {
    padding: 14px 18px;
    border-radius: 12px;
    font-size: 13.5px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
  }
  .alert-success { background: rgba(16,185,129,.1); border: 1px solid rgba(16,185,129,.25); color: #6ee7b7; }
  .alert-danger  { background: rgba(239,68,68,.1);  border: 1px solid rgba(239,68,68,.25);  color: #fca5a5; }

  /* ─── SEARCH BAR ─── */
  .search-bar {
    position: relative;
  }
  .search-bar input {
    padding-left: 38px;
  }
  .search-bar .search-icon {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--muted);
    font-size: 14px;
    pointer-events: none;
  }

  /* ─── PAGINATION ─── */
  .pagination {
    display: flex;
    align-items: center;
    gap: 4px;
    margin-top: 20px;
    justify-content: center;
  }

  .page-num {
    width: 32px; height: 32px;
    display: flex; align-items: center; justify-content: center;
    border-radius: 8px;
    font-size: 13px;
    cursor: pointer;
    border: 1px solid var(--border);
    background: var(--surface2);
    color: var(--text2);
    text-decoration: none;
    transition: all .15s;
  }
  .page-num:hover, .page-num.active {
    background: var(--accent);
    border-color: var(--accent);
    color: #fff;
  }

  /* ─── EMPTY STATE ─── */
  .empty-state {
    text-align: center;
    padding: 60px 20px;
    color: var(--muted);
  }
  .empty-state .icon { font-size: 48px; margin-bottom: 16px; opacity: .5; }
  .empty-state p { font-size: 14px; }

  /* ─── SCROLLBAR ─── */
  ::-webkit-scrollbar { width: 6px; height: 6px; }
  ::-webkit-scrollbar-track { background: transparent; }
  ::-webkit-scrollbar-thumb { background: var(--border2); border-radius: 3px; }
  ::-webkit-scrollbar-thumb:hover { background: var(--muted); }

  /* ─── RESPONSIVE ─── */
  @media (max-width: 768px) {
    .sidebar { transform: translateX(-100%); }
    .main-area { margin-left: 0; }
    .form-grid { grid-template-columns: 1fr; }
    .stats-grid { grid-template-columns: 1fr 1fr; }
  }
</style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="sidebar-brand">
    <div class="brand-logo">🔧</div>
    <div>
      <div class="brand-text">GudangMoto</div>
      <div class="brand-version">v1.0 — Admin Panel</div>
    </div>
  </div>

  <nav class="nav-section">
    <div class="nav-label">Menu Utama</div>
    <a href="dashboard.php" class="nav-item <?= $current_page === 'dashboard' ? 'active' : '' ?>">
      <span class="icon">📊</span> Dashboard
    </a>
    <a href="barang.php" class="nav-item <?= $current_page === 'barang' ? 'active' : '' ?>">
      <span class="icon">📦</span> Data Barang
    </a>
    <a href="kategori.php" class="nav-item <?= $current_page === 'kategori' ? 'active' : '' ?>">
      <span class="icon">🗂️</span> Kategori
    </a>
  </nav>

  <nav class="nav-section">
    <div class="nav-label">Transaksi</div>
    <a href="masuk.php" class="nav-item <?= $current_page === 'masuk' ? 'active' : '' ?>">
      <span class="icon">📥</span> Barang Masuk
    </a>
    <a href="keluar.php" class="nav-item <?= $current_page === 'keluar' ? 'active' : '' ?>">
      <span class="icon">📤</span> Barang Keluar
    </a>
  </nav>

  <nav class="nav-section">
    <div class="nav-label">Laporan</div>
    <a href="laporan.php" class="nav-item <?= $current_page === 'laporan' ? 'active' : '' ?>">
      <span class="icon">📋</span> Laporan Stok
    </a>
    <a href="laporan_transaksi.php" class="nav-item <?= $current_page === 'laporan_transaksi' ? 'active' : '' ?>">
      <span class="icon">💹</span> Laporan Transaksi
    </a>
  </nav>

  <div class="sidebar-footer">
    <div class="user-card">
      <div class="user-avatar"><?= strtoupper(substr($_SESSION['admin_nama'] ?? 'A', 0, 1)) ?></div>
      <div>
        <div class="user-name"><?= htmlspecialchars($_SESSION['admin_nama'] ?? 'Admin') ?></div>
        <div class="user-role">Administrator</div>
      </div>
    </div>
    <a href="logout.php" class="btn-logout">🚪 Keluar</a>
  </div>
</aside>

<!-- MAIN -->
<div class="main-area">
  <header class="topbar">
    <div class="page-breadcrumb">
      GudangMoto <span style="color:var(--border2)">›</span>
      <span class="current"><?= $page_title ?? 'Dashboard' ?></span>
    </div>
    <div class="topbar-actions">
      <div class="topbar-time" id="clock"></div>
    </div>
  </header>
  <div class="page-content">
