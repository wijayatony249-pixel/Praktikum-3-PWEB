<?php
require __DIR__ . '/db.php';

$pdo = getPdo();
$rows = $pdo->query(
    "SELECT k.nama AS kategori, m.nama, m.harga, m.stok
     FROM menu m
     JOIN kategori_menu k ON k.id = m.kategori_id
     WHERE m.aktif = 1
     ORDER BY k.nama, m.nama"
)->fetchAll();

$menuByKategori = [];
foreach ($rows as $row) {
    $menuByKategori[$row['kategori']][] = $row;
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Kafe Kita</title>
  <style>
    :root {
      --bg: #f8f5f1;
      --panel: #fff;
      --text: #1f2937;
      --accent: #0f766e;
      --line: #e5e7eb;
    }
    body {
      margin: 0;
      font-family: Georgia, "Times New Roman", serif;
      background: linear-gradient(180deg, #f8f5f1 0%, #f1ebe2 100%);
      color: var(--text);
    }
    .wrap {
      max-width: 920px;
      margin: 0 auto;
      padding: 24px;
    }
    .hero {
      background: var(--panel);
      border: 1px solid var(--line);
      border-radius: 12px;
      padding: 20px;
      margin-bottom: 16px;
    }
    h1 { margin: 0 0 8px; }
    .top-actions a {
      display: inline-block;
      text-decoration: none;
      background: var(--accent);
      color: #fff;
      padding: 8px 12px;
      border-radius: 8px;
    }
    .card {
      background: var(--panel);
      border: 1px solid var(--line);
      border-radius: 12px;
      padding: 16px;
      margin-bottom: 12px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 8px;
    }
    th, td {
      border: 1px solid var(--line);
      padding: 8px;
      text-align: left;
    }
    th { background: #f9fafb; }
    .stok-kosong { color: #b91c1c; font-weight: 700; }
    .muted { color: #6b7280; }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="hero">
      <h1>Kafe Kita</h1>
      <p class="muted">Menu harian terhubung langsung ke database.</p>
      <div class="top-actions">
        <a href="menu_simple.php">Kelola Menu (Admin)</a>
      </div>
    </div>

    <?php if (!$menuByKategori): ?>
      <div class="card">Belum ada menu aktif.</div>
    <?php else: ?>
      <?php foreach ($menuByKategori as $kategori => $items): ?>
        <div class="card">
          <h2><?= htmlspecialchars($kategori) ?></h2>
          <table>
            <tr>
              <th>Menu</th>
              <th>Harga</th>
              <th>Stok</th>
            </tr>
            <?php foreach ($items as $item): ?>
              <tr>
                <td><?= htmlspecialchars($item['nama']) ?></td>
                <td>Rp <?= number_format((float) $item['harga'], 0, ',', '.') ?></td>
                <td class="<?= (int) $item['stok'] <= 0 ? 'stok-kosong' : '' ?>">
                  <?= (int) $item['stok'] <= 0 ? 'Habis' : (int) $item['stok'] ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </table>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</body>
</html>
