<?php
require_once 'config.php';
cekLogin();

$page_title = 'Barang Masuk';

if (
    ($_GET['aksi'] ?? '') === 'hapus'
    && isset($_GET['id'])
) {

    $id = (int) $_GET['id'];

    // Ambil data transaksi
    $trx = $pdo->prepare("
        SELECT *
        FROM transaksi_masuk
        WHERE id = ?
    ");

    $trx->execute([$id]);

    $data = $trx->fetch();

    if ($data) {

        // Kurangi kembali stok barang
        $update = $pdo->prepare("
            UPDATE barang
            SET
                stok_dus = stok_dus - ?,
                stok_satuan = stok_satuan - ?
            WHERE id = ?
        ");

        $update->execute([
            $data['jumlah_dus'],
            $data['jumlah_satuan'],
            $data['id_barang']
        ]);

        // Hapus transaksi
        $delete = $pdo->prepare("
            DELETE FROM transaksi_masuk
            WHERE id = ?
        ");

        $delete->execute([$id]);
    }

    redirect('masuk.php');
}



if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && ($_GET['aksi'] ?? '') === 'tambah'
) {

    $id_barang     = $_POST['id_barang'] ?? '';
    $jumlah_dus    = (int) ($_POST['jumlah_dus'] ?? 0);
    $jumlah_satuan = (int) ($_POST['jumlah_satuan'] ?? 0);
    $harga_beli    = (int) ($_POST['harga_beli'] ?? 0);
    $supplier      = sanitize($_POST['supplier'] ?? '');
    $tanggal       = $_POST['tanggal'] ?? date('Y-m-d');

    $total =
        (($jumlah_dus * $harga_beli) + ($jumlah_satuan * $harga_beli));

    if ($id_barang) {

        $no_transaksi = generateNoTransaksi('MSK');

        // Insert transaksi
        $insert = $pdo->prepare("
            INSERT INTO transaksi_masuk
            (
                no_transaksi,
                id_barang,
                jumlah_dus,
                jumlah_satuan,
                harga_beli,
                total,
                supplier,
                tanggal
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $insert->execute([
            $no_transaksi,
            $id_barang,
            $jumlah_dus,
            $jumlah_satuan,
            $harga_beli,
            $total,
            $supplier,
            $tanggal
        ]);

        // Update stok barang
        $update = $pdo->prepare("
            UPDATE barang
            SET
                stok_dus = stok_dus + ?,
                stok_satuan = stok_satuan + ?
            WHERE id = ?
        ");

        $update->execute([
            $jumlah_dus,
            $jumlah_satuan,
            $id_barang
        ]);

        redirect('masuk.php');
    }
}

// Data barang
$barang_list = $pdo->query("
    SELECT *
    FROM barang
    ORDER BY nama_barang ASC
")->fetchAll();

// Ambil data transaksi masuk
$stmt = $pdo->query("
    SELECT 
        tm.*,
        b.nama_barang,
        b.kode_barang
    FROM transaksi_masuk tm
    LEFT JOIN barang b
        ON tm.id_barang = b.id
    ORDER BY tm.tanggal DESC
");

$transaksi = $stmt->fetchAll();

require_once 'header.php';
?>

<div class="page-header">

    <div>
        <h1 class="page-title">📥 Barang Masuk</h1>

        <p class="page-subtitle">
            Data transaksi barang masuk gudang
        </p>
    </div>

    <div style="display:flex;gap:10px;">

        <a href="?aksi=tambah" class="btn btn-primary">
            + Tambah Transaksi
        </a>

    </div>
    <?php if (($_GET['aksi'] ?? '') === 'tambah'): ?>

<div class="card" style="margin-bottom:20px;">

    <div class="card-header">
        <h3 class="card-title">
            ➕ Tambah Barang Masuk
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

                <label>Harga Beli</label>

                <input
                    type="number"
                    name="harga_beli"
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

            </div>

            <div>

                <label>Supplier</label>

                <input
                    type="text"
                    name="supplier"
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

                <a href="masuk.php" class="btn btn-secondary">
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

    <div class="stat-card" style="--stat-color:#10b981;--stat-bg:rgba(16,185,129,.1)">

        <div class="stat-icon">📥</div>

        <div class="stat-value">
            <?= count($transaksi) ?>
        </div>

        <div class="stat-label">
            Total Transaksi
        </div>

    </div>

    <div class="stat-card" style="--stat-color:#3b82f6;--stat-bg:rgba(59,130,246,.1)">

        <div class="stat-icon">💰</div>

        <div class="stat-value" style="font-size:18px;">

            <?php
            $total_nominal = 0;

            foreach ($transaksi as $t) {
                $total_nominal += $t['total'];
            }

            echo formatRupiah($total_nominal);
            ?>

        </div>

        <div class="stat-label">
            Total Nominal
        </div>

    </div>

</div>

<!-- Table -->
<div class="card">

    <div class="card-header">

        <h3 class="card-title">
            📋 Daftar Barang Masuk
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
                    <th>Harga Beli</th>
                    <th>Total</th>
                    <th>Supplier</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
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

                        <?= formatRupiah($t['harga_beli']) ?>

                    </td>

                    <td>

                        <strong style="color:var(--accent)">
                            <?= formatRupiah($t['total']) ?>
                        </strong>

                    </td>

                    <td>

                        <?= htmlspecialchars($t['supplier']) ?>

                    </td>

                    <td>

                        <?= date('d M Y', strtotime($t['tanggal'])) ?>

                    </td>

                    <td>

                        <span class="stat-badge badge-success">
                            Selesai
                        </span>

                    </td>

                    <td>

    <div style="display:flex;gap:8px;">

        <a
            href="masuk.php?aksi=hapus&id=<?= $t['id'] ?>"
            class="btn btn-danger btn-sm"
            onclick="return confirm('Yakin ingin menghapus transaksi ini?')"
        >
            🗑️ Hapus
        </a>

    </div>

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

<?php require_once 'footer.php'; ?>