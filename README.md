# Tubes SBD: Aplikasi Toko Buku (MySQL 8.4, 1 juta baris)

Aplikasi web sederhana (PHP + MySQL) untuk membuktikan basis data yang dirancang benar, tahan beban, bisa dipulihkan, dan aman.

## Arsitektur

```mermaid
flowchart LR
    B[Browser pengguna] -->|HTTP :8080| A[Container app<br/>PHP 8.3 + Apache]
    J[Apache JMeter<br/>mesin terpisah] -->|HTTP :8080| A
    A -->|PDO, akun app_toko<br/>hak minimal| M[(Container mysql<br/>MySQL 8.4 / InnoDB<br/>database tokobuku)]
    M --- V[(Volume data_mysql)]
    M --- K[/Folder ./backup<br/>dump + binlog/]
```

Alur data: browser memanggil halaman PHP, halaman memakai prepared statement lewat PDO ke MySQL. Rahasia (password DB, kunci AES) hanya ada di `.env`, tidak di kode.

## Cara menjalankan (butuh Docker Desktop)

```bash
git clone <url-repo> && cd tubes_sbd
chmod +x setup.sh
./setup.sh
```

`setup.sh` (aman dijalankan ulang) akan: membuat `.env` dari `.env.example`, menyalakan MySQL, membuat tabel, mengisi 1.000.000 baris pesanan lewat `generator.sql` (beberapa menit), membuat index dan trigger audit, membuat akun aplikasi `app_toko` dengan hak minimal, lalu menyalakan web di **http://localhost:8080**.

Akun uji (dibuat `buat_akun.php`):

| Username | Password | Role |
|---|---|---|
| admin | admin123 | admin |
| operator | operator123 | operator |
| manajer | manajer123 | manajer |
| pelanggan1 | pelanggan123 | pelanggan |

Akun pelanggan baru bisa mendaftar sendiri lewat halaman Daftar. Ganti semua password uji ini sebelum dipakai di luar demo.

## Fitur

| Fitur | File |
|---|---|
| Login dengan role berbeda, daftar akun | `public/login.php`, `public/daftar.php` |
| CRUD buku dan pelanggan | `public/crud.php` |
| Pencarian + filter + paginasi pesanan | `public/pesanan.php` |
| Transaksi checkout (stok, pesanan, pembayaran) | `public/checkout.php` |
| Laporan penjualan per bulan, 10 buku terlaris | `public/laporan.php` |
| Profil pelanggan, no HP terenkripsi AES | `public/profil.php` |

## Struktur berkas

```
schema.sql      struktur 6 tabel (Tahap 1)
generator.sql   data fiktif 1 juta baris + bukti ukuran tabel (Tahap 2)
index.sql       index tambahan
trigger.sql     trigger audit perubahan status pesanan
setup.sh        setup sekali jalan
app/            konfigurasi dan fungsi bersama
public/         halaman web (document root)
demo_sqli/      demo SQL Injection (versi rentan dan aman)
```

## Keamanan yang diterapkan

- Aplikasi tidak memakai `root`: akun `app_toko` hanya punya hak yang dibutuhkan per tabel (lihat `setup.sh`).
- Semua query memakai prepared statement (PDO, `EMULATE_PREPARES=false`); input divalidasi di backend.
- Password pengguna di-hash (`password_hash`, bcrypt); kolom `no_hp` dienkripsi `AES_ENCRYPT`, kunci dari environment variable `KUNCI_AES`.
- Token CSRF di semua form POST, cookie sesi `HttpOnly` dan `SameSite=Lax`.
- Trigger `trg_audit_status` mencatat siapa, kapan, dan perubahan status pesanan ke `log_audit`.

## Demo SQL Injection (lokal saja)

```bash
docker compose --profile demo up -d demo
```

Buka http://localhost:8081 dan ikuti petunjuk di halaman itu. Hentikan setelah demo: `docker compose stop demo`.

