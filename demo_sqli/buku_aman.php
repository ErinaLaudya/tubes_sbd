<?php
// Versi AMAN: prepared statement. Input dikirim terpisah dari SQL, jadi tidak pernah dibaca sebagai perintah SQL.
require __DIR__ . '/../app/lib.php';
$q = $_GET['q'] ?? '';
head('Cari Buku (VERSI AMAN)');
echo '<form method="get"><input name="q" size="70" value="' . h($q) . '" placeholder="cari judul..."><button>Cari</button></form>';
if ($q !== '') {
    $s = db()->prepare('SELECT id_buku, judul, kategori, penerbit, harga, tahun_terbit, stok FROM buku WHERE judul LIKE ? LIMIT 20');
    $s->execute([$q . '%']);
    $rows = $s->fetchAll();
    echo '<p><small>Query: <code>... WHERE judul LIKE ? LIMIT 20</code> dengan parameter: <code>' . h($q . '%') . '</code></small></p>';
    echo '<table><tr><th>id_buku</th><th>judul</th><th>kategori</th><th>penerbit</th><th>harga</th><th>tahun</th><th>stok</th></tr>';
    foreach ($rows as $r) { echo '<tr>'; foreach ($r as $v) echo '<td>' . h($v) . '</td>'; echo '</tr>'; }
    echo '</table>';
    if (!$rows) echo '<p>Tidak ada hasil.</p>';
}
foot();
