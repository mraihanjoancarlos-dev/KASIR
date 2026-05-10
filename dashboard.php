<?php
require_once 'config.php';
cekLogin();
$page_title = 'Dashboard';

// Stats
$total_barang  = $pdo->query("SELECT COUNT(*) FROM barang")->fetchColumn();
$total_stok    = $pdo->query("SELECT SUM(stok_dus * jumlah_per_dus + stok_satuan) FROM barang")->fetchColumn() ?? 0;
$total_masuk   = $pdo->query("SELECT COUNT(*) FROM transaksi_masuk WHERE MONTH(tanggal)=MONTH(NOW()) AND YEAR(tanggal)=YEAR(NOW())")->fetchColumn();
$total_keluar  = $pdo->query("SELECT COUNT(*) FROM transaksi_keluar WHERE MONTH(tanggal)=MONTH(NOW()) AND YEAR(tanggal)=YEAR(NOW())")->fetchColumn();

$nilai_stok    = $pdo->query("SELECT SUM((stok_dus * jumlah_per_dus + stok_satuan) * harga_beli) FROM barang")->fetchColumn() ?? 0;
$omset_bulan   = $pdo->query("SELECT SUM(total) FROM transaksi_keluar WHERE MONTH(tanggal)=MONTH(NOW()) AND YEAR(tanggal)=YEAR(NOW())")->fetchColumn() ?? 0;

// Stok hampir habis (< 5 satuan total)
$hampir_habis  = $pdo->query("SELECT b.*, k.nama_kategori FROM barang b LEFT JOIN kategori k ON b.id_kategori=k.id WHERE (b.stok_dus * b.jumlah_per_dus + b.stok_satuan) < 10 ORDER BY stok_dus ASC LIMIT 8")->fetchAll();

// Transaksi terbaru
$trx_terbaru = $pdo->query("
  (SELECT 'Masuk' as jenis, tm.no_transaksi, b.nama_barang, tm.jumlah_dus, tm.jumlah_satuan, tm.total, tm.tanggal
   FROM transaksi_masuk tm JOIN barang b ON tm.id_barang=b.id ORDER BY tm.created_at DESC LIMIT 5)
  UNION ALL
  (SELECT 'Keluar' as jenis, tk.no_transaksi, b.nama_barang, tk.jumlah_dus, tk.jumlah_satuan, tk.total, tk.tanggal
   FROM transaksi_keluar tk JOIN barang b ON tk.id_barang=b.id ORDER BY tk.created_at DESC LIMIT 5)
  ORDER BY tanggal DESC LIMIT 8
")->fetchAll();

require_once 'header.php';
?>

<div class="page-header">
  <div>
    <h1 class="page-title">Dashboard 📊</h1>
    <p class="page-subtitle">Selamat datang, <?= htmlspecialchars($_SESSION['admin_nama']) ?>! Berikut ringkasan gudang Anda.</p>
  </div>
  <div style="display:flex;gap:10px;">
    <a href="masuk.php?aksi=tambah" class="btn btn-secondary">📥 Barang Masuk</a>
    <a href="keluar.php?aksi=tambah" class="btn btn-primary">📤 Barang Keluar</a>
  </div>
</div>

<!-- Stats Grid -->
<div class="stats-grid">
  <div class="stat-card" style="--stat-color:#f97316;--stat-bg:rgba(249,115,22,.1)">
    <div class="stat-icon">📦</div>
    <div class="stat-value"><?= number_format($total_barang) ?></div>
    <div class="stat-label">Total Item Barang</div>
    <span class="stat-badge badge-info">Jenis produk</span>
  </div>
  <div class="stat-card" style="--stat-color:#3b82f6;--stat-bg:rgba(59,130,246,.1)">
    <div class="stat-icon">🏪</div>
    <div class="stat-value"><?= number_format($total_stok) ?></div>
    <div class="stat-label">Total Stok Satuan</div>
    <span class="stat-badge badge-success">Semua kategori</span>
  </div>
  <div class="stat-card" style="--stat-color:#10b981;--stat-bg:rgba(16,185,129,.1)">
    <div class="stat-icon">💰</div>
    <div class="stat-value" style="font-size:18px"><?= formatRupiah($nilai_stok) ?></div>
    <div class="stat-label">Nilai Stok (Harga Beli)</div>
    <span class="stat-badge badge-success">Saat ini</span>
  </div>
  <div class="stat-card" style="--stat-color:#8b5cf6;--stat-bg:rgba(139,92,246,.1)">
    <div class="stat-icon">📈</div>
    <div class="stat-value" style="font-size:18px"><?= formatRupiah($omset_bulan) ?></div>
    <div class="stat-label">Omset Bulan Ini</div>
    <span class="stat-badge badge-info">Penjualan</span>
  </div>
  <div class="stat-card" style="--stat-color:#10b981;--stat-bg:rgba(16,185,129,.1)">
    <div class="stat-icon">📥</div>
    <div class="stat-value"><?= $total_masuk ?></div>
    <div class="stat-label">Transaksi Masuk Bulan Ini</div>
    <span class="stat-badge badge-success">Bulan ini</span>
  </div>
  <div class="stat-card" style="--stat-color:#f59e0b;--stat-bg:rgba(245,158,11,.1)">
    <div class="stat-icon">📤</div>
    <div class="stat-value"><?= $total_keluar ?></div>
    <div class="stat-label">Transaksi Keluar Bulan Ini</div>
    <span class="stat-badge badge-warning">Bulan ini</span>
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">

<!-- Stok Hampir Habis -->
<div class="card">
  <div class="card-header">
    <h3 class="card-title">⚠️ Stok Hampir Habis</h3>
    <a href="barang.php" class="btn btn-secondary btn-sm">Lihat Semua</a>
  </div>
  <?php if ($hampir_habis): ?>
  <div class="table-wrapper">
    <table>
      <thead>
        <tr><th>Kode</th><th>Nama Barang</th><th>Stok</th><th>Status</th></tr>
      </thead>
      <tbody>
        <?php foreach ($hampir_habis as $h):
          $total_sat = $h['stok_dus'] * $h['jumlah_per_dus'] + $h['stok_satuan'];
        ?>
        <tr>
          <td><span class="kode-badge"><?= htmlspecialchars($h['kode_barang']) ?></span></td>
          <td><strong><?= htmlspecialchars($h['nama_barang']) ?></strong></td>
          <td><?= $total_sat ?> <?= htmlspecialchars($h['satuan']) ?></td>
          <td>
            <?php if ($total_sat == 0): ?>
              <span class="stat-badge badge-danger">Habis</span>
            <?php elseif ($total_sat < 5): ?>
              <span class="stat-badge badge-danger">Kritis</span>
            <?php else: ?>
              <span class="stat-badge badge-warning">Menipis</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php else: ?>
  <div class="empty-state"><div class="icon">✅</div><p>Semua stok aman</p></div>
  <?php endif; ?>
</div>

<!-- Transaksi Terbaru -->
<div class="card">
  <div class="card-header">
    <h3 class="card-title">🕐 Transaksi Terbaru</h3>
    <a href="laporan_transaksi.php" class="btn btn-secondary btn-sm">Lihat Semua</a>
  </div>
  <?php if ($trx_terbaru): ?>
  <div class="table-wrapper">
    <table>
      <thead>
        <tr><th>Jenis</th><th>Barang</th><th>Total</th><th>Tanggal</th></tr>
      </thead>
      <tbody>
        <?php foreach ($trx_terbaru as $t): ?>
        <tr>
          <td>
            <?php if ($t['jenis'] === 'Masuk'): ?>
              <span class="stat-badge badge-success">📥 Masuk</span>
            <?php else: ?>
              <span class="stat-badge badge-warning">📤 Keluar</span>
            <?php endif; ?>
          </td>
          <td style="max-width:140px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
            <strong><?= htmlspecialchars($t['nama_barang']) ?></strong>
          </td>
          <td><strong style="color:var(--accent)"><?= formatRupiah($t['total']) ?></strong></td>
          <td><?= date('d/m/y', strtotime($t['tanggal'])) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php else: ?>
  <div class="empty-state"><div class="icon">📋</div><p>Belum ada transaksi</p></div>
  <?php endif; ?>
</div>

</div><!-- end grid -->

<?php require_once 'footer.php'; ?>
