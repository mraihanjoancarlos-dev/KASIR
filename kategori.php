<?php
require_once 'config.php';
cekLogin();

$page_title = 'Kategori Barang';

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && ($_GET['aksi'] ?? '') === 'tambah'
) {

    $nama = sanitize($_POST['nama_kategori'] ?? '');
    $deskripsi = sanitize($_POST['deskripsi'] ?? '');

    if ($nama) {

        $insert = $pdo->prepare("
            INSERT INTO kategori
            (nama_kategori, deskripsi)
            VALUES (?, ?)
        ");

        $insert->execute([
            $nama,
            $deskripsi
        ]);

        redirect('kategori.php');
    }
}

// Ambil data kategori
$stmt = $pdo->query("
    SELECT *
    FROM kategori
    ORDER BY created_at DESC
");

$kategori = $stmt->fetchAll();

require_once 'header.php';
?>

<div class="page-header">

    <div>
        <h1 class="page-title">🏷️ Kategori Barang</h1>

        <p class="page-subtitle">
            Kelola kategori sparepart dan alat motor
        </p>
    </div>

    <div style="display:flex;gap:10px;">

        <a href="?aksi=tambah" class="btn btn-primary">
            + Tambah Kategori
        </a>

    </div>
    <?php if (($_GET['aksi'] ?? '') === 'tambah'): ?>

<div class="card" style="margin-bottom:20px;">

    <div class="card-header">

        <h3 class="card-title">
            ➕ Tambah Kategori
        </h3>

    </div>

    <form method="POST">

        <div style="padding:20px;display:flex;flex-direction:column;gap:16px;">

            <div>

                <label style="display:block;margin-bottom:8px;">
                    Nama Kategori
                </label>

                <input
                    type="text"
                    name="nama_kategori"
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

                <label style="display:block;margin-bottom:8px;">
                    Deskripsi
                </label>

                <textarea
                    name="deskripsi"
                    rows="4"
                    style="
                        width:100%;
                        padding:12px;
                        border-radius:10px;
                        border:1px solid var(--border);
                        background:var(--surface);
                        color:var(--text);
                    "
                ></textarea>

            </div>

            <div style="display:flex;gap:10px;">

                <button type="submit" class="btn btn-primary">
                    Simpan
                </button>

                <a href="kategori.php" class="btn btn-secondary">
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

        <div class="stat-icon">🏷️</div>

        <div class="stat-value">
            <?= count($kategori) ?>
        </div>

        <div class="stat-label">
            Total Kategori
        </div>

    </div>

</div>

<!-- Table -->
<div class="card">

    <div class="card-header">

        <h3 class="card-title">
            📋 Daftar Kategori
        </h3>

    </div>

    <?php if ($kategori): ?>

    <div class="table-wrapper">

        <table>

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Dibuat</th>
                    <th>Aksi</th>
                </tr>

            </thead>

            <tbody>

                <?php foreach ($kategori as $k): ?>

                <tr>

                    <td>

                        <span class="kode-badge">
                            #<?= $k['id'] ?>
                        </span>

                    </td>

                    <td>

                        <strong>
                            <?= htmlspecialchars($k['nama_kategori']) ?>
                        </strong>

                    </td>

                    <td>

                        <span style="color:var(--muted);font-size:14px;">

                            <?= htmlspecialchars($k['deskripsi']) ?>

                        </span>

                    </td>

                    <td>

                        <?= date('d M Y', strtotime($k['created_at'])) ?>

                    </td>

                    <td>

                        <div style="display:flex;gap:8px;">

                            <a href="#" class="btn btn-secondary btn-sm">
                                Edit
                            </a>

                            <a href="#" class="btn btn-danger btn-sm">
                                Hapus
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

        <div class="icon">🏷️</div>

        <p>
            Belum ada kategori
        </p>

    </div>

    <?php endif; ?>

</div>

<?php require_once 'footer.php'; ?>