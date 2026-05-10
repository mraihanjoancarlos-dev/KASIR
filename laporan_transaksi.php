<?php
require_once 'config.php';
cekLogin();

$page_title = 'Laporan Transaksi';

// Ambil transaksi masuk
$transaksi_masuk = $pdo->query("
    SELECT 
        tm.*,
        b.nama_barang
    FROM transaksi_masuk tm
    LEFT JOIN barang b
        ON tm.id_barang = b.id
    ORDER BY tm.tanggal DESC
")->fetchAll();

// Ambil transaksi keluar
$transaksi_keluar = $pdo->query("
    SELECT 
        tk.*,
        b.nama_barang
    FROM transaksi_keluar tk
    LEFT JOIN barang b
        ON tk.id_barang = b.id
    ORDER BY tk.tanggal DESC
")->fetchAll();

// Statistik
$total_masuk = 0;
$total_keluar = 0;

foreach ($transaksi_masuk as $m) {
    $total_masuk += $m['total'];
}

foreach ($transaksi_keluar as $k) {
    $total_keluar += $k['total'];
}

require_once 'header.php';
?>

<div class="page-header">

    <div>
        <h1 class="page-title">📊 Laporan Transaksi</h1>

        <p class="page-subtitle">
            Riwayat seluruh transaksi barang masuk dan keluar
        </p>
    </div>

</div>

<!-- Statistik -->
<div class="stats-grid">

    <div class="stat-card" style="--stat-color:#10b981;--stat-bg:rgba(16,185,129,.1)">

        <div class="stat-icon">📥</div>

        <div class="stat-value">
            <?= count($transaksi_masuk) ?>
        </div>

        <div class="stat-label">
            Total Barang Masuk
        </div>

    </div>

    <div class="stat-card" style="--stat-color:#f59e0b;--stat-bg:rgba(245,158,11,.1)">

        <div class="stat-icon">📤</div>

        <div class="stat-value">
            <?= count($transaksi_keluar) ?>
        </div>

        <div class="stat-label">
            Total Barang Keluar
        </div>

    </div>

    <div class="stat-card" style="--stat-color:#3b82f6;--stat-bg:rgba(59,130,246,.1)">

        <div class="stat-icon">💰</div>

        <div class="stat-value" style="font-size:18px;">

            <?= formatRupiah($total_masuk) ?>

        </div>

        <div class="stat-label">
            Total Pembelian
        </div>

    </div>

    <div class="stat-card" style="--stat-color:#ef4444;--stat-bg:rgba(239,68,68,.1)">

        <div class="stat-icon">🛒</div>

        <div class="stat-value" style="font-size:18px;">

            <?= formatRupiah($total_keluar) ?>

        </div>

        <div class="stat-label">
            Total Penjualan
        </div>

    </div>

</div>

<!-- Barang Masuk -->
<div class="card">

    <div class="card-header">

        <h3 class="card-title">
            📥 Transaksi Barang Masuk
        </h3>

    </div>

    <?php if ($transaksi_masuk): ?>

    <div class="table-wrapper">

        <table>

            <thead>

                <tr>
                    <th>No Transaksi</th>
                    <th>Barang</th>
                    <th>Jumlah</th>
                    <th>Total</th>
                    <th>Supplier</th>
                    <th>Tanggal</th>
                </tr>

            </thead>

            <tbody>

                <?php foreach ($transaksi_masuk as $m): ?>

                <tr>

                    <td>

                        <span class="kode-badge">

                            <?= htmlspecialchars($m['no_transaksi']) ?>

                        </span>

                    </td>

                    <td>

                        <strong>

                            <?= htmlspecialchars($m['nama_barang']) ?>

                        </strong>

                    </td>

                    <td>

                        <?= $m['jumlah_dus'] ?> dus /
                        <?= $m['jumlah_satuan'] ?> pcs

                    </td>

                    <td>

                        <strong style="color:var(--accent)">

                            <?= formatRupiah($m['total']) ?>

                        </strong>

                    </td>

                    <td>

                        <?= htmlspecialchars($m['supplier']) ?>

                    </td>

                    <td>

                        <?= date('d M Y', strtotime($m['tanggal'])) ?>

                    </td>

                </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

    <?php else: ?>

    <div class="empty-state">

        <div class="icon">📥</div>

        <p>
            Belum ada transaksi barang masuk
        </p>

    </div>

    <?php endif; ?>

</div>

<br>

<!-- Barang Keluar -->
<div class="card">

    <div class="card-header">

        <h3 class="card-title">
            📤 Transaksi Barang Keluar
        </h3>

    </div>

    <?php if ($transaksi_keluar): ?>

    <div class="table-wrapper">

        <table>

            <thead>

                <tr>
                    <th>No Transaksi</th>
                    <th>Barang</th>
                    <th>Jumlah</th>
                    <th>Total</th>
                    <th>Pelanggan</th>
                    <th>Tanggal</th>
                </tr>

            </thead>

            <tbody>

                <?php foreach ($transaksi_keluar as $k): ?>

                <tr>

                    <td>

                        <span class="kode-badge">

                            <?= htmlspecialchars($k['no_transaksi']) ?>

                        </span>

                    </td>

                    <td>

                        <strong>

                            <?= htmlspecialchars($k['nama_barang']) ?>

                        </strong>

                    </td>

                    <td>

                        <?= $k['jumlah_dus'] ?> dus /
                        <?= $k['jumlah_satuan'] ?> pcs

                    </td>

                    <td>

                        <strong style="color:var(--accent)">

                            <?= formatRupiah($k['total']) ?>

                        </strong>

                    </td>

                    <td>

                        <?= htmlspecialchars($k['pelanggan']) ?>

                    </td>

                    <td>

                        <?= date('d M Y', strtotime($k['tanggal'])) ?>

                    </td>

                </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

    <?php else: ?>

    <div class="empty-state">

        <div class="icon">📤</div>

        <p>
            Belum ada transaksi barang keluar
        </p>

    </div>

    <?php endif; ?>

</div>

<?php require_once 'footer.php'; ?>