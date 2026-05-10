<?php
require_once 'config.php';
cekLogin();

$page_title = 'Laporan Stok';

// Ambil data barang + kategori
$stmt = $pdo->query("
    SELECT 
        b.*,
        k.nama_kategori
    FROM barang b
    LEFT JOIN kategori k
        ON b.id_kategori = k.id
    ORDER BY b.nama_barang ASC
");

$barang = $stmt->fetchAll();

// Statistik
$total_barang = count($barang);

$total_stok = 0;
$stok_aman = 0;
$stok_menipis = 0;
$stok_habis = 0;

foreach ($barang as $b) {

    $stok =
        ($b['stok_dus'] * $b['jumlah_per_dus']) +
        $b['stok_satuan'];

    $total_stok += $stok;

    if ($stok <= 0) {
        $stok_habis++;
    } elseif ($stok < 10) {
        $stok_menipis++;
    } else {
        $stok_aman++;
    }
}

require_once 'header.php';
?>

<div class="page-header">

    <div>
        <h1 class="page-title">📊 Laporan Stok</h1>

        <p class="page-subtitle">
            Monitoring seluruh stok sparepart dan alat motor
        </p>
    </div>

</div>

<!-- Statistik -->
<div class="stats-grid">

    <div class="stat-card" style="--stat-color:#f97316;--stat-bg:rgba(249,115,22,.1)">

        <div class="stat-icon">📦</div>

        <div class="stat-value">
            <?= number_format($total_barang) ?>
        </div>

        <div class="stat-label">
            Total Barang
        </div>

    </div>

    <div class="stat-card" style="--stat-color:#3b82f6;--stat-bg:rgba(59,130,246,.1)">

        <div class="stat-icon">🏪</div>

        <div class="stat-value">
            <?= number_format($total_stok) ?>
        </div>

        <div class="stat-label">
            Total Stok
        </div>

    </div>

    <div class="stat-card" style="--stat-color:#10b981;--stat-bg:rgba(16,185,129,.1)">

        <div class="stat-icon">✅</div>

        <div class="stat-value">
            <?= $stok_aman ?>
        </div>

        <div class="stat-label">
            Stok Aman
        </div>

    </div>

    <div class="stat-card" style="--stat-color:#f59e0b;--stat-bg:rgba(245,158,11,.1)">

        <div class="stat-icon">⚠️</div>

        <div class="stat-value">
            <?= $stok_menipis ?>
        </div>

        <div class="stat-label">
            Stok Menipis
        </div>

    </div>

</div>

<!-- Table -->
<div class="card">

    <div class="card-header">

        <h3 class="card-title">
            📋 Data Stok Barang
        </h3>

    </div>

    <?php if ($barang): ?>

    <div class="table-wrapper">

        <table>

            <thead>

                <tr>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Stok Dus</th>
                    <th>Stok Satuan</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>

            </thead>

            <tbody>

                <?php foreach ($barang as $b): ?>

                <?php
                $stok_total =
                    ($b['stok_dus'] * $b['jumlah_per_dus']) +
                    $b['stok_satuan'];
                ?>

                <tr>

                    <td>

                        <span class="kode-badge">

                            <?= htmlspecialchars($b['kode_barang']) ?>

                        </span>

                    </td>

                    <td>

                        <strong>

                            <?= htmlspecialchars($b['nama_barang']) ?>

                        </strong>

                    </td>

                    <td>

                        <?= htmlspecialchars($b['nama_kategori']) ?>

                    </td>

                    <td>

                        <?= $b['stok_dus'] ?> dus

                    </td>

                    <td>

                        <?= $b['stok_satuan'] ?>
                        <?= htmlspecialchars($b['satuan']) ?>

                    </td>

                    <td>

                        <strong>

                            <?= $stok_total ?>

                        </strong>

                    </td>

                    <td>

                        <?php if ($stok_total <= 0): ?>

                            <span class="stat-badge badge-danger">
                                Habis
                            </span>

                        <?php elseif ($stok_total < 10): ?>

                            <span class="stat-badge badge-warning">
                                Menipis
                            </span>

                        <?php else: ?>

                            <span class="stat-badge badge-success">
                                Aman
                            </span>

                        <?php endif; ?>

                    </td>

                </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

    <?php else: ?>

    <div class="empty-state">

        <div class="icon">📦</div>

        <p>
            Tidak ada data barang
        </p>

    </div>

    <?php endif; ?>

</div>

<?php require_once 'footer.php'; ?>