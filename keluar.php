<?php
require_once 'config.php';
cekLogin();

$page_title = 'Barang Keluar';

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && ($_GET['aksi'] ?? '') === 'tambah'
) {

    $id_barang     = $_POST['id_barang'] ?? '';
    $jumlah_dus    = (int) ($_POST['jumlah_dus'] ?? 0);
    $jumlah_satuan = (int) ($_POST['jumlah_satuan'] ?? 0);
    $jenis_harga   = $_POST['jenis_harga'] ?? 'eceran';
    $pelanggan     = sanitize($_POST['pelanggan'] ?? '');
    $tanggal       = $_POST['tanggal'] ?? date('Y-m-d');

    // Ambil data barang
    $barang = $pdo->prepare("
        SELECT *
        FROM barang
        WHERE id = ?
    ");

    $barang->execute([$id_barang]);

    $b = $barang->fetch();

    if ($b) {

        // Harga jual
        if ($jenis_harga === 'operan') {
            $harga_jual = $b['harga_operan'];
        } else {
            $harga_jual = $b['harga_eceran'];
        }

        // Total
        $qty_total =
            ($jumlah_dus * $b['jumlah_per_dus']) +
            $jumlah_satuan;

        $total = $qty_total * $harga_jual;

        // Cek stok
        $stok_total =
            ($b['stok_dus'] * $b['jumlah_per_dus']) +
            $b['stok_satuan'];

        if ($qty_total <= $stok_total) {

            $no_transaksi = generateNoTransaksi('KLR');

            // Insert transaksi
            $insert = $pdo->prepare("
                INSERT INTO transaksi_keluar
                (
                    no_transaksi,
                    id_barang,
                    jumlah_dus,
                    jumlah_satuan,
                    jenis_harga,
                    harga_jual,
                    total,
                    pelanggan,
                    tanggal
                )
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");

            $insert->execute([
                $no_transaksi,
                $id_barang,
                $jumlah_dus,
                $jumlah_satuan,
                $jenis_harga,
                $harga_jual,
                $total,
                $pelanggan,
                $tanggal
            ]);

            // Kurangi stok

            $stok_dus_baru =
                $b['stok_dus'] - $jumlah_dus;

            $stok_satuan_baru =
                $b['stok_satuan'] - $jumlah_satuan;

            // Hindari minus
            if ($stok_dus_baru < 0) {
                $stok_dus_baru = 0;
            }

            if ($stok_satuan_baru < 0) {
                $stok_satuan_baru = 0;
            }

            $update = $pdo->prepare("
                UPDATE barang
                SET
                    stok_dus = ?,
                    stok_satuan = ?
                WHERE id = ?
            ");

            $update->execute([
                $stok_dus_baru,
                $stok_satuan_baru,
                $id_barang
            ]);

            redirect('keluar.php');
        }
    }
}

// Data barang
$barang_list = $pdo->query("
    SELECT *
    FROM barang
    ORDER BY nama_barang ASC
")->fetchAll();

// Ambil data transaksi keluar
$stmt = $pdo->query("
    SELECT 
        tk.*,
        b.nama_barang,
        b.kode_barang
    FROM transaksi_keluar tk
    LEFT JOIN barang b
        ON tk.id_barang = b.id
    ORDER BY tk.tanggal DESC
");

$transaksi = $stmt->fetchAll();

require_once 'header.php';
?>

<div class="page-header">

    <div>
        <h1 class="page-title">📤 Barang Keluar</h1>

        <p class="page-subtitle">
            Data transaksi penjualan barang keluar
        </p>
    </div>

    <div style="display:flex;gap:10px;">

        <a href="?aksi=tambah" class="btn btn-primary">
            + Tambah Penjualan
        </a>

    </div>
    <?php if (($_GET['aksi'] ?? '') === 'tambah'): ?>

<div class="card" style="margin-bottom:20px;">

    <div class="card-header">
        <h3 class="card-title">
            ➕ Tambah Barang Keluar
        </h3>
    </div>

    <form method="POST">

        <div style="padding:20px;display:flex;flex-direction:column;gap:16px;">

            <div>

                <label>Barang</label>

                <select
                    name="id_barang"
                    required
                    style="
                        width:100%;
                        padding:12px;
                        border-radius:10px;
                        background:var(--surface);
                        border:1px solid var(--border);
                        color:var(--text);
                    "
                >

                    <option value="">
                        Pilih Barang
                    </option>

                    <?php foreach ($barang_list as $b): ?>

                    <option value="<?= $b['id'] ?>">

                        <?= $b['nama_barang'] ?>

                    </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">

                <div>

                    <label>Jumlah Dus</label>

                    <input
                        type="number"
                        name="jumlah_dus"
                        value="0"
                        min="0"
                        style="
                            width:100%;
                            padding:12px;
                            border-radius:10px;
                            background:var(--surface);
                            border:1px solid var(--border);
                            color:var(--text);
                        "
                    >

                </div>

                <div>

                    <label>Jumlah Satuan</label>

                    <input
                        type="number"
                        name="jumlah_satuan"
                        value="0"
                        min="0"
                        style="
                            width:100%;
                            padding:12px;
                            border-radius:10px;
                            background:var(--surface);
                            border:1px solid var(--border);
                            color:var(--text);
                        "
                    >

                </div>

            </div>

            <div>

                <label>Jenis Harga</label>

                <select
                    name="jenis_harga"
                    style="
                        width:100%;
                        padding:12px;
                        border-radius:10px;
                        background:var(--surface);
                        border:1px solid var(--border);
                        color:var(--text);
                    "
                >

                    <option value="eceran">
                        Eceran
                    </option>

                    <option value="operan">
                        Operan
                    </option>

                </select>

            </div>

            <div>

                <label>Pelanggan</label>

                <input
                    type="text"
                    name="pelanggan"
                    style="
                        width:100%;
                        padding:12px;
                        border-radius:10px;
                        background:var(--surface);
                        border:1px solid var(--border);
                        color:var(--text);
                    "
                >

            </div>

            <div>

                <label>Tanggal</label>

                <input
                    type="date"
                    name="tanggal"
                    value="<?= date('Y-m-d') ?>"
                    style="
                        width:100%;
                        padding:12px;
                        border-radius:10px;
                        background:var(--surface);
                        border:1px solid var(--border);
                        color:var(--text);
                    "
                >

            </div>

            <div style="display:flex;gap:10px;">

                <button type="submit" class="btn btn-primary">
                    Simpan
                </button>

                <a href="keluar.php" class="btn btn-secondary">
                    Batal
                </a>

            </div>

        </div>

    </form>

</div>

<?php endif; ?>
</div>

<!-- Statistik -->
<div class="stats-grid">

    <div class="stat-card" style="--stat-color:#f59e0b;--stat-bg:rgba(245,158,11,.1)">

        <div class="stat-icon">📤</div>

        <div class="stat-value">
            <?= count($transaksi) ?>
        </div>

        <div class="stat-label">
            Total Transaksi
        </div>

    </div>

    <div class="stat-card" style="--stat-color:#10b981;--stat-bg:rgba(16,185,129,.1)">

        <div class="stat-icon">💰</div>

        <div class="stat-value" style="font-size:18px;">

            <?php
            $total_penjualan = 0;

            foreach ($transaksi as $t) {
                $total_penjualan += $t['total'];
            }

            echo formatRupiah($total_penjualan);
            ?>

        </div>

        <div class="stat-label">
            Total Penjualan
        </div>

    </div>

</div>

<!-- Table -->
<div class="card">

    <div class="card-header">

        <h3 class="card-title">
            📋 Daftar Barang Keluar
        </h3>

    </div>

    <?php if ($transaksi): ?>

    <div class="table-wrapper">

        <table>

            <thead>

                <tr>
                    <th>No Transaksi</th>
                    <th>Barang</th>
                    <th>Jumlah</th>
                    <th>Jenis Harga</th>
                    <th>Harga Jual</th>
                    <th>Total</th>
                    <th>Pelanggan</th>
                    <th>Tanggal</th>
                </tr>

            </thead>

            <tbody>

                <?php foreach ($transaksi as $t): ?>

                <tr>

                    <td>

                        <span class="kode-badge">
                            <?= htmlspecialchars($t['no_transaksi']) ?>
                        </span>

                    </td>

                    <td>

                        <div style="display:flex;flex-direction:column;gap:2px;">

                            <strong>
                                <?= htmlspecialchars($t['nama_barang']) ?>
                            </strong>

                            <span style="font-size:12px;color:var(--muted)">
                                <?= htmlspecialchars($t['kode_barang']) ?>
                            </span>

                        </div>

                    </td>

                    <td>

                        <div style="display:flex;flex-direction:column;gap:2px;">

                            <span>
                                <?= $t['jumlah_dus'] ?> dus
                            </span>

                            <span style="font-size:12px;color:var(--muted)">
                                <?= $t['jumlah_satuan'] ?> pcs
                            </span>

                        </div>

                    </td>

                    <td>

                        <?php if ($t['jenis_harga'] == 'operan'): ?>

                            <span class="stat-badge badge-info">
                                Operan
                            </span>

                        <?php else: ?>

                            <span class="stat-badge badge-success">
                                Eceran
                            </span>

                        <?php endif; ?>

                    </td>

                    <td>

                        <?= formatRupiah($t['harga_jual']) ?>

                    </td>

                    <td>

                        <strong style="color:var(--accent)">
                            <?= formatRupiah($t['total']) ?>
                        </strong>

                    </td>

                    <td>

                        <?= htmlspecialchars($t['pelanggan']) ?>

                    </td>

                    <td>

                        <?= date('d M Y', strtotime($t['tanggal'])) ?>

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