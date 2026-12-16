# Tahap 4: Bottleneck yang ditemukan dan perbaikannya

Pengukuran dilakukan langsung di MySQL dan lewat aplikasi PHP pada data 1.000.000 baris `pesanan`
(MySQL 8.0, 1 CPU, PHP built-in server). Angka di mesin lain akan berbeda; jalankan `./uji_bottleneck.sh`
untuk mengukur ulang di komputer sendiri dan pakai angka itu di laporan. Hasil uji JMeter (kelompok C)
dipakai untuk memastikan titik jenuh yang sama muncul saat banyak pengguna.

## Ringkasan

Angka berupa rentang karena waktu antar pengukuran berfluktuasi; yang konsisten adalah rasio sebelum/sesudahnya.

| # | Bottleneck | Sebelum | Sesudah | Perbaikan |
|---|---|---|---|---|
| 1 | Laporan "10 buku terlaris" | 2,4 sampai 4,0 detik | 0,19 sampai 0,38 detik (sekitar 10x) | Query ditulis ulang (agregasi per buku dulu, baru JOIN) + index `idx_pesanan_buku_status_jml` |
| 2 | Laporan "penjualan per bulan" | 0,47 sampai 0,73 detik tiap dibuka | 0,0009 detik untuk permintaan berikutnya | Cache hasil 60 detik (`cache_ambil` di `app/lib.php`) |
| 3 | Pesanan, halaman dalam (p=30000) | 1,0 sampai 1,6 detik | 0,14 sampai 0,19 detik (sekitar 8x) | Deferred join di `public/pesanan.php` |
| 4 | Pesanan, filter + halaman dalam (status Selesai, Juli 2025, p=3) | 2,37 detik | 0,004 detik | Deferred join (rencana eksekusi lebih baik) |
| 5 | Laporan dibuka 5 pengguna bersamaan (20 permintaan) | 64,3 detik total, 0,31 req/detik | 0,84 detik total, 23,8 req/detik | Gabungan #1 dan #2 |

## Yang dicoba tapi tidak dipakai (hasil negatif)

- Index `(status, tanggal_pesan, total_harga)` untuk laporan bulanan: justru lebih lambat (1,6 sampai 2,6 detik).
  Kondisi `status <> 'Dibatalkan'` membuat MySQL memindai dua rentang index lalu membuat tabel sementara.
- Menulis ulang laporan terlaris **tanpa** index baru: hanya turun dari 2,6 ke 1,9 detik. Index dan query baru harus dipakai bersama.
- Mengubah urutan kunci di `checkout.php` (kunci baris buku di akhir transaksi): 274 dari 320 transaksi mengalami
  deadlock (8 pengguna x 40 transaksi pada satu buku populer), sedangkan urutan sekarang (`SELECT ... FOR UPDATE`
  di awal) 0 deadlock. Penyebabnya: `INSERT` ke `pesanan` memberi kunci *shared* pada baris buku (pemeriksaan foreign key),
  lalu `UPDATE` stok meminta kunci *exclusive*, sehingga dua transaksi saling menunggu. `checkout.php` **tidak diubah**.

## Harga yang dibayar

- Index baru menambah sekitar 22 MB (index `pesanan` 102,7 MB menjadi 125,2 MB) dan membuat `INSERT` sedikit lebih lambat
  (2.000 insert: 2,1 detik, sekitar 1 ms per insert).
- Cache laporan membuat data laporan paling lama 60 detik tertinggal dari kondisi sebenarnya.
- Deferred join membuat satu kasus sedikit lebih lambat: filter tanggal saja pada bulan Desember 2025
  dari 0,004 detik menjadi 0,065 detik (rencana eksekusi berubah). Masih jauh di bawah 1 detik.

## Bottleneck yang tidak diperbaiki (bahan analisis)

- Login memakai bcrypt (cost 10): CPU berat per permintaan login. Ini sengaja demi keamanan.
- `OFFSET` tetap membaca baris yang dilewati. Solusi lanjutan: keyset pagination (`WHERE id_pesanan < ?`).
- Satu buku populer yang dipesan banyak orang tetap antre di kunci baris (`Innodb_row_lock_waits` naik). Itu perilaku yang benar
  untuk menjaga stok tidak negatif.
