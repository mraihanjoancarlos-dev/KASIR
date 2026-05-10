```php
<?php
require_once 'config.php';
cekLogin();

$page_title = 'Data Barang';

if (
    ($_GET['aksi'] ?? '') === 'hapus'
    && isset($_GET['id'])
) {

    $id = (int) $_GET['id'];

    $delete = $pdo->prepare("
        DELETE FROM barang
        WHERE id = ?
    ");

    $delete->execute([$id]);

    redirect('barang.php');
}

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && ($_GET['aksi'] ?? '') === 'tambah'
) {

    $kode_barang    = sanitize($_POST['kode_barang'] ?? '');
    $nama_barang    = sanitize($_POST['nama_barang'] ?? '');
    $id_kategori    = $_POST['id_kategori'] ?? '';
    $satuan         = sanitize($_POST['satuan'] ?? '');
    $jumlah_per_dus = (int) ($_POST['jumlah_per_dus'] ?? 0);

    $stok_dus       = (int) ($_POST['stok_dus'] ?? 0);
    $stok_satuan    = (int) ($_POST['stok_satuan'] ?? 0);

    $harga_beli     = (int) ($_POST['harga_beli'] ?? 0);
    $harga_operan   = (int) ($_POST['harga_operan'] ?? 0);
    $harga_eceran   = (int) ($_POST['harga_eceran'] ?? 0);

    if ($nama_barang && $kode_barang) {

        $insert = $pdo->prepare("
            INSERT INTO barang
            (
                kode_barang,
                nama_barang,
                id_kategori,
                satuan,
                jumlah_per_dus,
                stok_dus,
                stok_satuan,
                harga_beli,
                harga_operan,
                harga_eceran
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $insert->execute([
            $kode_barang,
            $nama_barang,
            $id_kategori,
            $satuan,
            $jumlah_per_dus,
            $stok_dus,
            $stok_satuan,
            $harga_beli,
            $harga_operan,
            $harga_eceran
        ]);

        redirect('barang.php');
    }
}

// Data kategori
$kategori_list = $pdo->query("
    SELECT *
    FROM kategori
    ORDER BY nama_kategori ASC
")->fetchAll();

// Ambil data barang + kategori
$stmt = $pdo->query("
    SELECT 
        b.*,
        k.nama_kategori
    FROM barang b
    LEFT JOIN kategori k 
        ON b.id_kategori = k.id
    ORDER BY b.created_at DESC
");

$barang = $stmt->fetchAll();

require_once 'header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">📦 Data Barang</h1>
        <p class="page-subtitle">
            Kelola seluruh stok sparepart dan alat motor
        </p>
    </div>

    <div style="display:flex;gap:10px;">
        <a href="?aksi=tambah" class="btn btn-primary">
            + Tambah Barang
        </a>
    </div>
    <?php if (($_GET['aksi'] ?? '') === 'tambah'): ?>

<div class="card" style="margin-bottom:20px;">

    <div class="card-header">
        <h3 class="card-title">
            ➕ Tambah Barang
        </h3>
    </div>

    <form method="POST">

        <div style="padding:20px;display:flex;flex-direction:column;gap:16px;">

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">

                <div>

                    <label>Kode Barang</label>

                    <input
                        type="text"
                        name="kode_barang"
                        required
                        style="
                            width:100%;
                            padding:12px;
                            border-radius:10px;
                            border:1px solid var(--border);
                            background:var(--surface);
                            color:var(--text);
                        "
                    >

                </div>

                <div>

                    <label>Nama Barang</label>

                    <input
                        type="text"
                        name="nama_barang"
                        required
                        style="
                            width:100%;
                            padding:12px;
                            border-radius:10px;
                            border:1px solid var(--border);
                            background:var(--surface);
                            color:var(--text);
                        "
                    >

                </div>

            </div>

            <div>

                <label>Kategori</label>

                <select
                    name="id_kategori"
                    required
                    style="
                        width:100%;
                        padding:12px;
                        border-radius:10px;
                        border:1px solid var(--border);
                        background:var(--surface);
                        color:var(--text);
                    "
                >

                    <option value="">
                        Pilih Kategori
                    </option>

                    <?php foreach ($kategori_list as $k): ?>

                    <option value="<?= $k['id'] ?>">

                        <?= htmlspecialchars($k['nama_kategori']) ?>

                    </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">

                <div>

                    <label>Satuan</label>

                    <input
                        type="text"
                        name="satuan"
                        placeholder="pcs"
                        required
                        style="
                            width:100%;
                            padding:12px;
                            border-radius:10px;
                            border:1px solid var(--border);
                            background:var(--surface);
                            color:var(--text);
                        "
                    >

                </div>

                <div>

                    <label>Jumlah per Dus</label>

                    <input
                        type="number"
                        name="jumlah_per_dus"
                        value="1"
                        required
                        style="
                            width:100%;
                            padding:12px;
                            border-radius:10px;
                            border:1px solid var(--border);
                            background:var(--surface);
                            color:var(--text);
                        "
                    >

                </div>

            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">

                <div>

                    <label>Stok Dus</label>

                    <input
                        type="number"
                        name="stok_dus"
                        value="0"
                        style="
                            width:100%;
                            padding:12px;
                            border-radius:10px;
                            border:1px solid var(--border);
                            background:var(--surface);
                            color:var(--text);
                        "
                    >

                </div>

                <div>

                    <label>Stok Satuan</label>

                    <input
                        type="number"
                        name="stok_satuan"
                        value="0"
                        style="
                            width:100%;
                            padding:12px;
                            border-radius:10px;
                            border:1px solid var(--border);
                            background:var(--surface);
                            color:var(--text);
                        "
                    >

                </div>

            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;">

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
                            border:1px solid var(--border);
                            background:var(--surface);
                            color:var(--text);
                        "
                    >

                </div>

                <div>

                    <label>Harga Operan</label>

                    <input
                        type="number"
                        name="harga_operan"
                        required
                        style="
                            width:100%;
                            padding:12px;
                            border-radius:10px;
                            border:1px solid var(--border);
                            background:var(--surface);
                            color:var(--text);
                        "
                    >

                </div>

                <div>

                    <label>Harga Eceran</label>

                    <input
                        type="number"
                        name="harga_eceran"
                        required
                        style="
                            width:100%;
                            padding:12px;
                            border-radius:10px;
                            border:1px solid var(--border);
                            background:var(--surface);
                            color:var(--text);
                        "
                    >

                </div>

            </div>

            <div style="display:flex;gap:10px;">

                <button type="submit" class="btn btn-primary">
                    Simpan
                </button>

                <a href="barang.php" class="btn btn-secondary">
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

    <div class="stat-card" style="--stat-color:#f97316;--stat-bg:rgba(249,115,22,.1)">
        <div class="stat-icon">📦</div>
        <div class="stat-value">
            <?= count($barang) ?>
        </div>
        <div class="stat-label">
            Total Barang
        </div>
    </div>

    <div class="stat-card" style="--stat-color:#10b981;--stat-bg:rgba(16,185,129,.1)">
        <div class="stat-icon">🏪</div>
        <div class="stat-value">
            <?php
            $total_stok = 0;

            foreach ($barang as $b) {
                $total_stok +=
                    ($b['stok_dus'] * $b['jumlah_per_dus']) +
                    $b['stok_satuan'];
            }

            echo number_format($total_stok);
            ?>
        </div>
        <div class="stat-label">
            Total Stok
        </div>
    </div>

    <div class="stat-card" style="--stat-color:#3b82f6;--stat-bg:rgba(59,130,246,.1)">
        <div class="stat-icon">💰</div>
        <div class="stat-value" style="font-size:18px;">
            <?php
            $nilai_stok = 0;

            foreach ($barang as $b) {

                $stok =
                    ($b['stok_dus'] * $b['jumlah_per_dus']) +
                    $b['stok_satuan'];

                $nilai_stok += $stok * $b['harga_beli'];
            }

            echo formatRupiah($nilai_stok);
            ?>
        </div>

        <div class="stat-label">
            Nilai Stok
        </div>
    </div>

</div>

<!-- Table -->
<div class="card">

    <div class="card-header">
        <h3 class="card-title">
            📋 Daftar Barang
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
                    <th>Harga Beli</th>
                    <th>Harga Grosir</th>
                    <th>Harga Eceran</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th>Aksi</th>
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
                        <?= formatRupiah($b['harga_beli']) ?>
                    </td>

                    <td>
                        <?= formatRupiah($b['harga_operan']) ?>
                    </td>

                    <td>
                        <?= formatRupiah($b['harga_eceran']) ?>
                    </td>

                    <td>

                        <div style="display:flex;flex-direction:column;gap:2px;">

                            <span>
                                <?= $b['stok_dus'] ?> dus
                            </span>

                            <span style="font-size:12px;color:var(--muted)">
                                <?= $b['stok_satuan'] ?>
                                <?= htmlspecialchars($b['satuan']) ?>
                            </span>

                        </div>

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
                    
                    <td>

                        <div style="display:flex;gap:8px;">

                        <a
                            href="barang.php?aksi=hapus&id=<?= $b['id'] ?>"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Yakin ingin menghapus barang ini?')"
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

        <div class="icon">📦</div>

        <p>
            Belum ada data barang
        </p>

    </div>

    <?php endif; ?>

</div>

<?php require_once 'footer.php'; ?>
```
