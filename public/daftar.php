<?php
require __DIR__ . '/../app/lib.php';
if (user()) { header('Location: index.php'); exit; }
$pesan = ''; $ok = false;
$v = ['nama' => '', 'kota' => '', 'tanggal_lahir' => '', 'email' => '', 'username' => '', 'no_hp' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    chk();
    foreach ($v as $k => $_) $v[$k] = trim($_POST[$k] ?? '');
    $pw = $_POST['password'] ?? '';
    $d = DateTime::createFromFormat('Y-m-d', $v['tanggal_lahir']);
    if ($v['nama'] === '' || $v['kota'] === '') $pesan = 'Nama dan kota wajib diisi.';
    elseif (!filter_var($v['email'], FILTER_VALIDATE_EMAIL)) $pesan = 'Email tidak valid.';
    elseif ($v['no_hp'] !== '' && !preg_match('/^[0-9+]{8,15}$/', $v['no_hp'])) $pesan = 'No HP 8-15 karakter (angka atau +).';
    elseif (!preg_match('/^[A-Za-z0-9_]{4,30}$/', $v['username'])) $pesan = 'Username 4-30 karakter: huruf, angka, atau garis bawah.';
    elseif (strlen($pw) < 8 || strlen($pw) > 72) $pesan = 'Password 8-72 karakter.';
    elseif (!$d || $d->format('Y-m-d') !== $v['tanggal_lahir'] || $d > new DateTime()) $pesan = 'Tanggal lahir tidak valid.';
    else {
        $db = db();
        try {
            $db->beginTransaction();
            $db->prepare("INSERT INTO pelanggan (nama,kota,tanggal_lahir,email,no_hp,tgl_daftar) VALUES (?,?,?,?,IF(? = '', NULL, AES_ENCRYPT(?, ?)),CURDATE())")
               ->execute([$v['nama'], $v['kota'], $v['tanggal_lahir'], $v['email'], $v['no_hp'], $v['no_hp'], $v['no_hp'] === '' ? '' : kunci()]);
            $id = (int)$db->lastInsertId();
            $db->prepare("INSERT INTO pengguna (username,password_hash,role,id_pelanggan) VALUES (?,?,'pelanggan',?)")
               ->execute([$v['username'], password_hash($pw, PASSWORD_DEFAULT), $id]);
            $db->commit(); $ok = true;
        } catch (PDOException $e) {
            if ($db->inTransaction()) $db->rollBack();
            $pesan = ($e->errorInfo[1] ?? 0) == 1062 ? 'Username atau email sudah dipakai.' : 'Pendaftaran gagal, coba lagi.';
        }
    }
}
head('Daftar');
if ($ok) {
    echo '<div class="p">Pendaftaran berhasil. <a href="login.php">Masuk sekarang</a></div>';
} else {
    if ($pesan) echo '<div class="p">' . h($pesan) . '</div>';
    echo '<form method="post">' . tok()
       . '<input name="nama" placeholder="Nama lengkap" maxlength="50" value="' . h($v['nama']) . '" required><br>'
       . '<input name="kota" placeholder="Kota" maxlength="30" value="' . h($v['kota']) . '" required><br>'
       . 'Tanggal lahir <input type="date" name="tanggal_lahir" value="' . h($v['tanggal_lahir']) . '" required><br>'
       . '<input type="email" name="email" placeholder="Email" maxlength="60" value="' . h($v['email']) . '" required><br>'
       . '<input name="no_hp" placeholder="No HP (opsional)" maxlength="15" value="' . h($v['no_hp']) . '"><br>'
       . '<input name="username" placeholder="Username" maxlength="30" value="' . h($v['username']) . '" required><br>'
       . '<input type="password" name="password" placeholder="Password (min. 8 karakter)" minlength="8" required><br>'
       . '<button>Daftar</button></form><p>Sudah punya akun? <a href="login.php">Masuk</a></p>';
}
foot();
