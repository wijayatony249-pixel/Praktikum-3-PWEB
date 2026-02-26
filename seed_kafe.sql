INSERT INTO kategori_menu (nama)
VALUES ('Kopi'), ('Non-Kopi'), ('Makanan Ringan')
ON DUPLICATE KEY UPDATE nama = VALUES(nama);

INSERT INTO menu (kategori_id, nama, harga, stok, aktif)
SELECT km.id, 'Americano', 22000, 100, 1
FROM kategori_menu km
WHERE km.nama = 'Kopi'
  AND NOT EXISTS (
      SELECT 1 FROM menu m WHERE m.kategori_id = km.id AND m.nama = 'Americano'
  );

INSERT INTO menu (kategori_id, nama, harga, stok, aktif)
SELECT km.id, 'Cafe Latte', 28000, 100, 1
FROM kategori_menu km
WHERE km.nama = 'Kopi'
  AND NOT EXISTS (
      SELECT 1 FROM menu m WHERE m.kategori_id = km.id AND m.nama = 'Cafe Latte'
  );

INSERT INTO menu (kategori_id, nama, harga, stok, aktif)
SELECT km.id, 'Matcha Latte', 30000, 80, 1
FROM kategori_menu km
WHERE km.nama = 'Non-Kopi'
  AND NOT EXISTS (
      SELECT 1 FROM menu m WHERE m.kategori_id = km.id AND m.nama = 'Matcha Latte'
  );

INSERT INTO menu (kategori_id, nama, harga, stok, aktif)
SELECT km.id, 'French Fries', 25000, 60, 1
FROM kategori_menu km
WHERE km.nama = 'Makanan Ringan'
  AND NOT EXISTS (
      SELECT 1 FROM menu m WHERE m.kategori_id = km.id AND m.nama = 'French Fries'
  );

INSERT INTO meja (kode, kapasitas, status)
VALUES
('A1', 2, 'kosong'),
('A2', 2, 'kosong'),
('B1', 4, 'kosong'),
('B2', 4, 'kosong')
ON DUPLICATE KEY UPDATE kapasitas = VALUES(kapasitas);
