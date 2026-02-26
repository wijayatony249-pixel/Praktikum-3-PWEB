<?php

require __DIR__ . '/db.php';

$pdo = getPdo();
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create' || $action === 'update') {
        $id = (int) ($_POST['id'] ?? 0);
        $kategoriId = (int) ($_POST['kategori_id'] ?? 0);
        $nama = trim($_POST['nama'] ?? '');
        $harga = (float) ($_POST['harga'] ?? 0);
        $stok = (int) ($_POST['stok'] ?? 0);
        $aktif = isset($_POST['aktif']) ? 1 : 0;

        if ($kategoriId <= 0) {
            $errors[] = 'Kategori wajib dipilih.';
        }
        if ($nama === '') {
            $errors[] = 'Nama menu wajib diisi.';
        }
        if ($harga <= 0) {
            $errors[] = 'Harga harus lebih dari 0.';
        }
        if ($stok < 0) {
            $errors[] = 'Stok tidak boleh negatif.';
        }

        if (!$errors) {
            try {
                if ($action === 'create') {
                    $stmt = $pdo->prepare(
                        'INSERT INTO menu (kategori_id, nama, harga, stok, aktif) VALUES (:kategori_id, :nama, :harga, :stok, :aktif)'
                    );
                    $stmt->execute([
                        ':kategori_id' => $kategoriId,
                        ':nama' => $nama,
                        ':harga' => $harga,
                        ':stok' => $stok,
                        ':aktif' => $aktif,
                    ]);
                    $success = 'Menu berhasil ditambahkan.';
                } else {
                    $stmt = $pdo->prepare(
                        'UPDATE menu SET kategori_id = :kategori_id, nama = :nama, harga = :harga, stok = :stok, aktif = :aktif WHERE id = :id'
                    );
                    $stmt->execute([
                        ':id' => $id,
                        ':kategori_id' => $kategoriId,
                        ':nama' => $nama,
                        ':harga' => $harga,
                        ':stok' => $stok,
                        ':aktif' => $aktif,
                    ]);
                    $success = 'Menu berhasil diperbarui.';
                }
            } catch (Throwable $e) {
                $errors[] = 'Gagal menyimpan data: ' . $e->getMessage();
            }
        }
    }

    if ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            try {
                $stmt = $pdo->prepare('DELETE FROM menu WHERE id = :id');
                $stmt->execute([':id' => $id]);
                $success = 'Menu berhasil dihapus.';
            } catch (Throwable $e) {
                $errors[] = 'Gagal menghapus data: ' . $e->getMessage();
            }
        }
    }
}

$kategori = $pdo->query('SELECT id, nama FROM kategori_menu ORDER BY nama')->fetchAll();
$menuList = $pdo->query(
    'SELECT m.id, m.kategori_id, k.nama AS kategori_nama, m.nama, m.harga, m.stok, m.aktif
     FROM menu m
     JOIN kategori_menu k ON k.id = m.kategori_id
     ORDER BY m.id DESC'
)->fetchAll();

$editData = null;
if (isset($_GET['edit'])) {
    $editId = (int) $_GET['edit'];
    $stmt = $pdo->prepare('SELECT id, kategori_id, nama, harga, stok, aktif FROM menu WHERE id = :id');
    $stmt->execute([':id' => $editId]);
    $editData = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Menu Kafe</title>
    <style>
        body { font-family: "Segoe UI", Tahoma, sans-serif; margin: 24px; background: #f7f7f7; color: #1f2937; }
        .container { max-width: 980px; margin: 0 auto; background: #fff; border: 1px solid #e5e7eb; border-radius: 10px; padding: 20px; }
        h1, h2 { margin: 0 0 12px; }
        form { margin-bottom: 20px; padding: 14px; background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; }
        label { display: block; margin-top: 10px; font-weight: 600; }
        input, select { width: 100%; box-sizing: border-box; padding: 8px; margin-top: 6px; border: 1px solid #d1d5db; border-radius: 6px; }
        .row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .actions { display: flex; gap: 8px; margin-top: 14px; }
        button, a.btn { border: none; border-radius: 6px; padding: 9px 12px; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-primary { background: #0f766e; color: #fff; }
        .btn-danger { background: #b91c1c; color: #fff; }
        .btn-secondary { background: #374151; color: #fff; }
        table { width: 100%; border-collapse: collapse; background: #fff; }
        th, td { border: 1px solid #e5e7eb; padding: 8px; text-align: left; }
        th { background: #f3f4f6; }
        .msg-ok { margin-bottom: 12px; color: #065f46; }
        .msg-err { margin-bottom: 12px; color: #991b1b; }
        .inline { display: inline; }
    </style>
</head>
<body>
<div class="container">
    <h1>CRUD Menu Kafe</h1>
    <?php if ($success !== ''): ?>
        <div class="msg-ok"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if ($errors): ?>
        <div class="msg-err">
            <?php foreach ($errors as $error): ?>
                <div><?= htmlspecialchars($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <h2><?= $editData ? 'Edit Menu' : 'Tambah Menu' ?></h2>
    <form method="post">
        <input type="hidden" name="action" value="<?= $editData ? 'update' : 'create' ?>">
        <input type="hidden" name="id" value="<?= (int) ($editData['id'] ?? 0) ?>">

        <label for="kategori_id">Kategori</label>
        <select id="kategori_id" name="kategori_id" required>
            <option value="">-- Pilih Kategori --</option>
            <?php foreach ($kategori as $k): ?>
                <option value="<?= (int) $k['id'] ?>" <?= (isset($editData['kategori_id']) && (int) $editData['kategori_id'] === (int) $k['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($k['nama']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="nama">Nama Menu</label>
        <input id="nama" name="nama" required value="<?= htmlspecialchars($editData['nama'] ?? '') ?>">

        <div class="row">
            <div>
                <label for="harga">Harga</label>
                <input id="harga" name="harga" type="number" min="1" step="0.01" required value="<?= htmlspecialchars((string) ($editData['harga'] ?? '')) ?>">
            </div>
            <div>
                <label for="stok">Stok</label>
                <input id="stok" name="stok" type="number" min="0" required value="<?= htmlspecialchars((string) ($editData['stok'] ?? 0)) ?>">
            </div>
        </div>

        <label>
            <input type="checkbox" name="aktif" <?= !isset($editData['aktif']) || (int) $editData['aktif'] === 1 ? 'checked' : '' ?>>
            Aktif
        </label>

        <div class="actions">
            <button class="btn-primary" type="submit"><?= $editData ? 'Simpan Perubahan' : 'Tambah Menu' ?></button>
            <?php if ($editData): ?>
                <a class="btn btn-secondary" href="menu_crud.php">Batal Edit</a>
            <?php endif; ?>
        </div>
    </form>

    <h2>Daftar Menu</h2>
    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Kategori</th>
            <th>Nama</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aktif</th>
            <th>Aksi</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($menuList as $m): ?>
            <tr>
                <td><?= (int) $m['id'] ?></td>
                <td><?= htmlspecialchars($m['kategori_nama']) ?></td>
                <td><?= htmlspecialchars($m['nama']) ?></td>
                <td><?= number_format((float) $m['harga'], 2, ',', '.') ?></td>
                <td><?= (int) $m['stok'] ?></td>
                <td><?= (int) $m['aktif'] === 1 ? 'Ya' : 'Tidak' ?></td>
                <td>
                    <a class="btn btn-secondary" href="menu_crud.php?edit=<?= (int) $m['id'] ?>">Edit</a>
                    <form class="inline" method="post" onsubmit="return confirm('Yakin hapus menu ini?');">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= (int) $m['id'] ?>">
                        <button class="btn-danger" type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
