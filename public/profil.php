<?php
require __DIR__ . '/../app/lib.php';
need('pelanggan');
$u = user(); $idp = (int)$u['id_pelanggan']; $pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    chk();
    $hp = trim($_POST['no_hp'] ?? '');
    if (!preg_match('/^[0-9+]{8,15}$/', $hp)) {
        $pesan = 'No HP 8-15 karakter (angka atau +).';
    } else {
        db()->prepare('UPDATE pelanggan SET no_hp = AES_ENCRYPT(?, ?) WHERE id_pelanggan = ?')->execute([$hp, kunci(), $idp]);
        $pesan = 'No HP disimpan (terenkripsi AES di database).';
    }
}
$s = db()->prepare('SELECT nama, kota, email, CAST(AES_DECRYPT(no_hp, ?) AS CHAR) AS hp FROM pelanggan WHERE id_pelanggan = ?');
$s->execute([kunci(), $idp]);
$p = $s->fetch();
head('Profil');
if ($pesan) echo '<div class="p">' . h($pesan) . '</div>';
if (!$p) { echo '<p>Data pelanggan tidak ditemukan.</p>'; foot(); exit; }
echo '<table><tr><th>Nama</th><td>' . h($p['nama']) . '</td></tr><tr><th>Kota</th><td>' . h($p['kota']) . '</td></tr>'
   . '<tr><th>Email</th><td>' . h($p['email']) . '</td></tr><tr><th>No HP</th><td>' . h($p['hp'] ?? '(belum diisi)') . '</td></tr></table>'
   . '<form method="post">' . tok() . '<input name="no_hp" placeholder="No HP baru" maxlength="15" required><button>Simpan</button></form>';
foot();
