# Deploy Database Kafe (Laragon -> Debian 11)

## 1) Persiapan di server Debian 11

Jalankan di Debian (root atau sudo):

```bash
sudo mysql -e "CREATE DATABASE IF NOT EXISTS kafe_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
sudo mysql -e "CREATE USER IF NOT EXISTS 'kafe_user'@'%' IDENTIFIED BY 'ganti_password_kuat';"
sudo mysql -e "GRANT ALL PRIVILEGES ON kafe_db.* TO 'kafe_user'@'%'; FLUSH PRIVILEGES;"
```

Edit bind address MySQL/MariaDB agar bisa remote:

- File umum MySQL: `/etc/mysql/mysql.conf.d/mysqld.cnf`
- File umum MariaDB: `/etc/mysql/mariadb.conf.d/50-server.cnf`

Set:

```ini
bind-address = 0.0.0.0
```

Restart service:

```bash
sudo systemctl restart mysql
# atau
sudo systemctl restart mariadb
```

Buka firewall port 3306 (jika pakai UFW):

```bash
sudo ufw allow 3306/tcp
```

## 2) Konfigurasi dari Laragon (Windows)

Di PowerShell (folder proyek ini), set environment variable:

```powershell
$env:DB_HOST = "IP_DEBIAN_11_ANDA"
$env:DB_PORT = "3306"
$env:DB_NAME = "kafe_db"
$env:DB_USER = "kafe_user"
$env:DB_PASS = "ganti_password_kuat"
```

## 3) Deploy via PHP

Pastikan extension `pdo_mysql` aktif di PHP Laragon, lalu jalankan:

```powershell
php .\deploy.php
```

Jika sukses, akan muncul:

`Sukses deploy schema + seed ke database kafe_db`

## 4) Verifikasi cepat

```sql
USE kafe_db;
SHOW TABLES;
SELECT * FROM kategori_menu;
SELECT * FROM menu;
```

## 5) Website Kafe + CRUD

Jalankan web server Laragon, lalu buka:

- Website publik: `http://localhost/Praktikum%203/index.php`
- Admin CRUD simpel: `http://localhost/Praktikum%203/menu_simple.php`
- Admin CRUD lengkap: `http://localhost/Praktikum%203/menu_crud.php`

Jika project Anda berada di root lain, sesuaikan URL dengan folder project tersebut.
