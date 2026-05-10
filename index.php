<?php
require_once 'config.php';

// Jika sudah login, redirect ke dashboard
if (isset($_SESSION['admin_id'])) {
    redirect('dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Username dan password wajib diisi!';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ?");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        // Password: admin123 (hash bcrypt)
        // Untuk login pertama, password default: admin123
        if ($admin && $password === $admin['password']) {
            $_SESSION['admin_id']       = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin_nama']     = $admin['nama_lengkap'];
            redirect('dashboard.php');
        } else {
            $error = 'Username atau password salah!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — GudangMoto</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --bg:       #0a0d12;
    --surface:  #111620;
    --border:   #1e2535;
    --accent:   #f97316;
    --accent2:  #fb923c;
    --text:     #e8eaf0;
    --muted:    #6b7280;
    --danger:   #ef4444;
  }

  body {
    font-family: 'DM Sans', sans-serif;
    background: var(--bg);
    color: var(--text);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    position: relative;
  }

  /* Animated background */
  body::before {
    content: '';
    position: fixed;
    inset: 0;
    background:
      radial-gradient(ellipse 80% 60% at 20% 20%, rgba(249,115,22,.12) 0%, transparent 60%),
      radial-gradient(ellipse 60% 50% at 80% 80%, rgba(251,146,60,.08) 0%, transparent 60%);
    pointer-events: none;
  }

  /* Grid pattern */
  body::after {
    content: '';
    position: fixed;
    inset: 0;
    background-image:
      linear-gradient(rgba(255,255,255,.02) 1px, transparent 1px),
      linear-gradient(90deg, rgba(255,255,255,.02) 1px, transparent 1px);
    background-size: 40px 40px;
    pointer-events: none;
  }

  .login-wrapper {
    display: flex;
    width: 900px;
    max-width: 95vw;
    min-height: 560px;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 40px 80px rgba(0,0,0,.6);
    position: relative;
    z-index: 1;
    animation: slideUp .6s cubic-bezier(.16,1,.3,1);
  }

  @keyframes slideUp {
    from { opacity: 0; transform: translateY(30px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  /* Left Panel */
  .panel-left {
    flex: 1;
    background: linear-gradient(135deg, #f97316 0%, #ea580c 50%, #c2410c 100%);
    padding: 60px 50px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    position: relative;
    overflow: hidden;
  }

  .panel-left::before {
    content: '';
    position: absolute;
    width: 300px; height: 300px;
    border-radius: 50%;
    background: rgba(255,255,255,.08);
    top: -80px; right: -80px;
  }

  .panel-left::after {
    content: '';
    position: absolute;
    width: 200px; height: 200px;
    border-radius: 50%;
    background: rgba(255,255,255,.06);
    bottom: -60px; left: -40px;
  }

  .brand {
    position: relative;
    z-index: 1;
  }

  .brand-icon {
    width: 60px; height: 60px;
    background: rgba(255,255,255,.2);
    border-radius: 16px;
    display: flex; align-items: center; justify-content: center;
    font-size: 28px;
    margin-bottom: 24px;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,.3);
  }

  .brand h1 {
    font-family: 'Syne', sans-serif;
    font-size: 36px;
    font-weight: 800;
    color: #fff;
    line-height: 1.1;
    margin-bottom: 12px;
  }

  .brand p {
    color: rgba(255,255,255,.8);
    font-size: 14px;
    line-height: 1.6;
  }

  .stats-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    position: relative;
    z-index: 1;
  }

  .stat-box {
    background: rgba(255,255,255,.12);
    border: 1px solid rgba(255,255,255,.2);
    border-radius: 12px;
    padding: 16px;
    backdrop-filter: blur(10px);
  }

  .stat-box .num {
    font-family: 'Syne', sans-serif;
    font-size: 22px;
    font-weight: 700;
    color: #fff;
  }

  .stat-box .label {
    font-size: 11px;
    color: rgba(255,255,255,.7);
    margin-top: 2px;
  }

  /* Right Panel */
  .panel-right {
    width: 400px;
    padding: 60px 50px;
    display: flex;
    flex-direction: column;
    justify-content: center;
  }

  .login-title {
    font-family: 'Syne', sans-serif;
    font-size: 28px;
    font-weight: 700;
    color: var(--text);
    margin-bottom: 8px;
  }

  .login-sub {
    font-size: 14px;
    color: var(--muted);
    margin-bottom: 40px;
  }

  .form-group {
    margin-bottom: 20px;
  }

  .form-group label {
    display: block;
    font-size: 12px;
    font-weight: 500;
    color: var(--muted);
    text-transform: uppercase;
    letter-spacing: .08em;
    margin-bottom: 8px;
  }

  .form-group input {
    width: 100%;
    background: rgba(255,255,255,.04);
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 14px 18px;
    color: var(--text);
    font-family: 'DM Sans', sans-serif;
    font-size: 15px;
    transition: all .2s;
    outline: none;
  }

  .form-group input:focus {
    border-color: var(--accent);
    background: rgba(249,115,22,.05);
    box-shadow: 0 0 0 4px rgba(249,115,22,.1);
  }

  .form-group input::placeholder { color: #374151; }

  .error-msg {
    background: rgba(239,68,68,.1);
    border: 1px solid rgba(239,68,68,.3);
    border-radius: 10px;
    padding: 12px 16px;
    color: #fca5a5;
    font-size: 13px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .btn-login {
    width: 100%;
    background: linear-gradient(135deg, var(--accent), var(--accent2));
    border: none;
    border-radius: 12px;
    padding: 16px;
    color: #fff;
    font-family: 'Syne', sans-serif;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    letter-spacing: .03em;
    transition: all .2s;
    margin-top: 8px;
    position: relative;
    overflow: hidden;
  }

  .btn-login::after {
    content: '';
    position: absolute;
    inset: 0;
    background: rgba(255,255,255,0);
    transition: background .2s;
  }

  .btn-login:hover { transform: translateY(-1px); box-shadow: 0 8px 24px rgba(249,115,22,.4); }
  .btn-login:active { transform: translateY(0); }

  .hint {
    margin-top: 20px;
    text-align: center;
    font-size: 12px;
    color: var(--muted);
    border-top: 1px solid var(--border);
    padding-top: 20px;
  }

  .hint span { color: var(--accent); font-weight: 500; }

  @media (max-width: 700px) {
    .panel-left { display: none; }
    .panel-right { width: 100%; padding: 40px 32px; }
  }
</style>
</head>
<body>
<div class="login-wrapper">
  <!-- Panel Kiri -->
  <div class="panel-left">
    <div class="brand">
      <div class="brand-icon">🔧</div>
      <h1>Gudang<br>Moto</h1>
      <p>Sistem Informasi Gudang<br>Alat & Sparepart Motor</p>
    </div>
    <div class="stats-grid">
      <div class="stat-box">
        <div class="num">💼</div>
        <div class="label">Manajemen Stok</div>
      </div>
      <div class="stat-box">
        <div class="num">📊</div>
        <div class="label">Laporan Real-time</div>
      </div>
      <div class="stat-box">
        <div class="num">🏷️</div>
        <div class="label">Multi Harga</div>
      </div>
      <div class="stat-box">
        <div class="num">🔒</div>
        <div class="label">Aman & Terpercaya</div>
      </div>
    </div>
  </div>

  <!-- Panel Kanan -->
  <div class="panel-right">
    <h2 class="login-title">Selamat Datang 👋</h2>
    <p class="login-sub">Masuk ke akun administrator Anda</p>

    <?php if ($error): ?>
    <div class="error-msg">⚠️ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="index.php">
      <div class="form-group">
        <label>Username</label>
        <input type="text" name="username" placeholder="Masukkan username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" autocomplete="username" required>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" placeholder="Masukkan password" autocomplete="current-password" required>
      </div>
      <button type="submit" class="btn-login">Masuk ke Dashboard →</button>
    </form>

    <div class="hint">
      Default login: <span>admin</span> / <span>admin123</span>
    </div>
  </div>
</div>
</body>
</html>
