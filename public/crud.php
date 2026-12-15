<?php
require __DIR__ . '/../app/lib.php';
$T = [
 'buku' => ['pk' => 'id_buku', 'cari' => 'judul', 'tulis' => ['admin', 'operator'],
   'f' => ['judul' => 'text', 'kategori' => 'text', 'penerbit' => 'text', 'harga' => 'number', 'tahun_terbit' => 'number', 'stok' => 'number']],
 'pelanggan' => ['pk' => 'id_pelanggan', 'cari' => 'nama', 'tulis' => ['admin'],
   'f' => ['nama' => 'text', 'kota' => 'text', 'tanggal_lahir' => 'date', 'email' => 'email', 'tgl_daftar' => 'date']],
];
$t = $_GET['t'] ?? 'buku';
if (!isset($T[$t])) exit('Tabel tidak dikenal');
$c = $T[$t]; $pk = $c['pk']; $cols = array_keys($c['f']);
need(...($t === 'pelanggan' ? ['admin'] : []));
$boleh = in_array(user()['role'], $c['tulis']);
$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    need(...$c['tulis']); chk();
    try {
        $a = $_POST['aksi'] ?? ''; $id = (int)($_POST['id'] ?? 0);
        $v = []; foreach ($cols as $k) $v[] = trim($_POST[$k] ?? '');
        if ($a === 'tambah') {
            db()->prepare("INSERT INTO $t (" . implode(',', $cols) . ") VALUES (" . implode(',', array_fill(0, count($cols), '?')) . ")")->execute($v);
            $pesan = 'Data ditambahkan.';
        } elseif ($a === 'ubah') {
            db()->prepare("UPDATE $t SET " . implode('=?,', $cols) . "=? WHERE $pk=?")->execute([...$v, $id]);
            $pesan = 'Data diubah.';
        } elseif ($a === 'hapus') {
            db()->prepare("DELETE FROM $t WHERE $pk=?")->execute([$id]);
            $pesan = 'Data dihapus.';
        }
    } catch (PDOException $e) { $pesan = 'Gagal: data tidak valid atau masih dipakai tabel lain.'; }
}
$q = trim($_GET['q'] ?? ''); $hal = max(1, (int)($_GET['p'] ?? 1)); $per = 20;
$s = db()->prepare("SELECT * FROM $t WHERE {$c['cari']} LIKE :q ORDER BY $pk LIMIT :l OFFSET :o");
$s->bindValue(':q', $q . '%'); $s->bindValue(':l', $per + 1, PDO::PARAM_INT); $s->bindValue(':o', ($hal - 1) * $per, PDO::PARAM_INT);
$s->execute();
$rows = $s->fetchAll(); $ada = count($rows) > $per; $rows = array_slice($rows, 0, $per);
$edit = null;
if ($boleh && isset($_GET['edit'])) { $e = db()->prepare("SELECT * FROM $t WHERE $pk=?"); $e->execute([(int)$_GET['edit']]); $edit = $e->fetch(); }
head(ucfirst($t));
if ($pesan) echo '<div class="p">' . h($pesan) . '</div>';
echo '<form method="get"><input type="hidden" name="t" value="' . h($t) . '"><input name="q" placeholder="Cari ' . h($c['cari']) . '" value="' . h($q) . '"><button>Cari</button></form>';
if ($boleh) {
    echo '<form method="post"><b>' . ($edit ? 'Ubah data' : 'Tambah data') . '</b><br>' . tok()
       . '<input type="hidden" name="aksi" value="' . ($edit ? 'ubah' : 'tambah') . '"><input type="hidden" name="id" value="' . h($edit[$pk] ?? 0) . '">';
    foreach ($c['f'] as $k => $ty) echo '<input type="' . $ty . '" name="' . $k . '" placeholder="' . $k . '" value="' . h($edit[$k] ?? '') . '" required>';
    echo '<button>Simpan</button></form>';
}
echo '<table><tr><th>' . $pk . '</th>';
foreach ($cols as $k) echo '<th>' . $k . '</th>';
if ($boleh) echo '<th>Aksi</th>';
echo '</tr>';
foreach ($rows as $r) {
    echo '<tr><td>' . h($r[$pk]) . '</td>';
    foreach ($cols as $k) echo '<td>' . h($r[$k]) . '</td>';
    if ($boleh) echo '<td><a href="?t=' . $t . '&edit=' . h($r[$pk]) . '">Ubah</a> <form method="post" style="display:inline" onsubmit="return confirm(\'Hapus?\')">' . tok()
       . '<input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="' . h($r[$pk]) . '"><button>Hapus</button></form></td>';
    echo '</tr>';
}
echo '</table><p>Halaman ' . $hal;
if ($hal > 1) echo ' <a href="?t=' . $t . '&q=' . urlencode($q) . '&p=' . ($hal - 1) . '">&laquo; Sebelumnya</a>';
if ($ada) echo ' <a href="?t=' . $t . '&q=' . urlencode($q) . '&p=' . ($hal + 1) . '">Berikutnya &raquo;</a>';
echo '</p>';
foot();
