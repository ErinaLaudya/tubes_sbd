<?php
require __DIR__ . '/../app/lib.php';
need('admin', 'manajer');
// Tahap 4: kedua query menghitung 1 juta baris, jadi hasilnya di-cache 60 detik (lihat docs/tahap4_bottleneck.md).
$bulanan = cache_ambil('laporan_bulanan', 60, fn() => db()->query(
    "SELECT DATE_FORMAT(tanggal_pesan,'%Y-%m') b, COUNT(*) n, SUM(total_harga) t FROM pesanan WHERE status<>'Dibatalkan' GROUP BY b ORDER BY b"
)->fetchAll());
// Agregasi per buku dulu (memakai index idx_pesanan_buku_status_jml), baru JOIN ke 10 baris hasilnya saja.
$terlaris = cache_ambil('laporan_terlaris', 60, fn() => db()->query(
    "SELECT b.judul, x.n FROM (SELECT id_buku, SUM(jumlah) n FROM pesanan WHERE status<>'Dibatalkan' GROUP BY id_buku ORDER BY n DESC LIMIT 10) x JOIN buku b USING(id_buku) ORDER BY x.n DESC"
)->fetchAll());
head('Laporan');
echo '<h3>Penjualan per bulan (tanpa pesanan batal)</h3><table><tr><th>Bulan</th><th>Jumlah pesanan</th><th>Total (Rp)</th></tr>';
foreach ($bulanan as $r)
    echo '<tr><td>' . h($r['b']) . '</td><td>' . number_format($r['n'], 0, ',', '.') . '</td><td>' . number_format($r['t'], 0, ',', '.') . '</td></tr>';
echo '</table><h3>10 buku terlaris</h3><table><tr><th>Judul</th><th>Terjual</th></tr>';
foreach ($terlaris as $r)
    echo '<tr><td>' . h($r['judul']) . '</td><td>' . number_format($r['n'], 0, ',', '.') . '</td></tr>';
echo '</table><p><small>Data laporan diperbarui paling lama setiap 60 detik.</small></p>';
foot();
