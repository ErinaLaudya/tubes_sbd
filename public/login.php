<?php
require __DIR__ . '/../app/lib.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    chk();
    $s = db()->prepare('SELECT * FROM pengguna WHERE username = ?');
    $s->execute([$_POST['username'] ?? '']);
    $r = $s->fetch();
    if ($r && password_verify($_POST['password'] ?? '', $r['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['u'] = ['id' => $r['id_pengguna'], 'username' => $r['username'], 'role' => $r['role'], 'id_pelanggan' => $r['id_pelanggan']];
        header('Location: index.php'); exit;
    }
    $err = 'Username atau password salah';
}
head('Login');
if ($err) echo '<div class="p">' . h($err) . '</div>';
echo '<form method="post">' . tok() . '<input name="username" placeholder="Username" required><br><input type="password" name="password" placeholder="Password" required><br><button>Masuk</button></form>'
   . '<p>Belum punya akun? <a href="daftar.php">Daftar</a></p>';
foot();
