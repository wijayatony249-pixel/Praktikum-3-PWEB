<?php
require __DIR__ . '/db.php';

$pdo = getPdo();
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);
    $kategoriId = (int) ($_POST['kategori_id'] ?? 0);
    $nama = trim($_POST['nama'] ?? '');
    $harga = (float) ($_POST['harga'] ?? 0);
    $stok = (int) ($_POST['stok'] ?? 0);
    $aktif = isset($_POST['aktif']) ? 1 : 0;

    if ($action === 'add') {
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
        $msg = 'Data ditambahkan.';
    }

    if ($action === 'update' && $id > 0) {
        $stmt = $pdo->prepare(
            'UPDATE menu SET kategori_id=:kategori_id, nama=:nama, harga=:harga, stok=:stok, aktif=:aktif WHERE id=:id'
        );
        $stmt->execute([
            ':id' => $id,
            ':kategori_id' => $kategoriId,
            ':nama' => $nama,
            ':harga' => $harga,
            ':stok' => $stok,
            ':aktif' => $aktif,
        ]);
        $msg = 'Data diupdate.';
    }

    if ($action === 'delete' && $id > 0) {
        $stmt = $pdo->prepare('DELETE FROM menu WHERE id=:id');
        $stmt->execute([':id' => $id]);
        $msg = 'Data dihapus.';
    }
}

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM menu WHERE id=:id');
    $stmt->execute([':id' => (int) $_GET['edit']]);
    $edit = $stmt->fetch();
}

$kategori = $pdo->query('SELECT id, nama FROM kategori_menu ORDER BY nama')->fetchAll();
$rows = $pdo->query(
    'SELECT m.id, m.nama, m.harga, m.stok, m.aktif, m.kategori_id, k.nama kategori_nama
     FROM menu m JOIN kategori_menu k ON k.id = m.kategori_id ORDER BY m.id DESC'
)->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>CRUD Simpel Menu</title>
</head>
<body>
  <h2>CRUD Simpel Menu</h2>
  <?php if ($msg): ?><p><b><?= htmlspecialchars($msg) ?></b></p><?php endif; ?>

  <form method="post">
    <input type="hidden" name="action" value="<?= $edit ? 'update' : 'add' ?>">
    <input type="hidden" name="id" value="<?= (int) ($edit['id'] ?? 0) ?>">

    <p>
      Kategori:
      <select name="kategori_id" required>
        <option value="">Pilih</option>
        <?php foreach ($kategori as $k): ?>
          <option value="<?= (int) $k['id'] ?>" <?= ((int) ($edit['kategori_id'] ?? 0) === (int) $k['id']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($k['nama']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </p>
    <p>Nama: <input name="nama" required value="<?= htmlspecialchars($edit['nama'] ?? '') ?>"></p>
    <p>Harga: <input name="harga" type="number" step="0.01" min="1" required value="<?= htmlspecialchars((string) ($edit['harga'] ?? '')) ?>"></p>
    <p>Stok: <input name="stok" type="number" min="0" required value="<?= htmlspecialchars((string) ($edit['stok'] ?? 0)) ?>"></p>
    <p>
      <label><input type="checkbox" name="aktif" <?= !isset($edit['aktif']) || (int) $edit['aktif'] === 1 ? 'checked' : '' ?>> Aktif</label>
    </p>
    <button type="submit"><?= $edit ? 'Update' : 'Tambah' ?></button>
    <?php if ($edit): ?><a href="menu_simple.php">Batal</a><?php endif; ?>
  </form>

  <table border="1" cellpadding="6" cellspacing="0">
    <tr>
      <th>No</th><th>Kategori</th><th>Nama</th><th>Harga</th><th>Stok</th><th>Aktif</th><th>Aksi</th>
    </tr>
    <?php foreach ($rows as $i => $r): ?>
      <tr>
        <td><?= $i + 1 ?></td>
        <td><?= htmlspecialchars($r['kategori_nama']) ?></td>
        <td><?= htmlspecialchars($r['nama']) ?></td>
        <td><?= htmlspecialchars((string) $r['harga']) ?></td>
        <td><?= (int) $r['stok'] ?></td>
        <td><?= (int) $r['aktif'] === 1 ? 'Ya' : 'Tidak' ?></td>
        <td>
          <a href="menu_simple.php?edit=<?= (int) $r['id'] ?>">Edit</a>
          <form method="post" style="display:inline">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
            <button type="submit" onclick="return confirm('Hapus data?')">Hapus</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
</body>
</html>
