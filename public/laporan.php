<?php
require __DIR__ . '/../app/lib.php';
need('admin', 'manajer');
head('Laporan');
echo '<h3>Penjualan per bulan (tanpa pesanan batal)</h3><table><tr><th>Bulan</th><th>Jumlah pesanan</th><th>Total (Rp)</th></tr>';
foreach (db()->query("SELECT DATE_FORMAT(tanggal_pesan,'%Y-%m') b, COUNT(*) n, SUM(total_harga) t FROM pesanan WHERE status<>'Dibatalkan' GROUP BY b ORDER BY b") as $r)
    echo '<tr><td>' . h($r['b']) . '</td><td>' . number_format($r['n'], 0, ',', '.') . '</td><td>' . number_format($r['t'], 0, ',', '.') . '</td></tr>';
echo '</table><h3>10 buku terlaris</h3><table><tr><th>Judul</th><th>Terjual</th></tr>';
foreach (db()->query("SELECT b.judul, SUM(p.jumlah) n FROM pesanan p JOIN buku b USING(id_buku) WHERE p.status<>'Dibatalkan' GROUP BY p.id_buku, b.judul ORDER BY n DESC LIMIT 10") as $r)
    echo '<tr><td>' . h($r['judul']) . '</td><td>' . number_format($r['n'], 0, ',', '.') . '</td></tr>';
echo '</table>';
foot();
