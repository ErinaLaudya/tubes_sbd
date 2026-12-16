<?php
// !!! SENGAJA RENTAN. Hanya untuk demo Tahap 6 poin 8 di komputer sendiri. JANGAN dipakai di aplikasi asli. !!!
require __DIR__ . '/../app/lib.php';
$q = $_GET['q'] ?? '';
head('Cari Buku (VERSI RENTAN)');
echo '<form method="get"><input name="q" size="70" value="' . h($q) . '" placeholder="cari judul..."><button>Cari</button></form>';
if ($q !== '') {
    $sql = "SELECT id_buku, judul, kategori, penerbit, harga, tahun_terbit, stok FROM buku WHERE judul LIKE '$q%' LIMIT 20";
    echo '<p><small>Query yang dijalankan: <code>' . h($sql) . '</code></small></p>';
    try {
        echo '<table><tr><th>id_buku</th><th>judul</th><th>kategori</th><th>penerbit</th><th>harga</th><th>tahun</th><th>stok</th></tr>';
        foreach (db()->query($sql) as $r) {
            echo '<tr>'; foreach ($r as $v) echo '<td>' . h($v) . '</td>'; echo '</tr>';
        }
        echo '</table>';
    } catch (PDOException $e) {
        echo '<div class="p">Error MySQL: ' . h($e->getMessage()) . '</div>';
    }
}
foot();
