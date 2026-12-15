<?php
if (PHP_SAPI !== 'cli') session_start();
function db(): PDO {
    static $p = null;
    if (!$p) {
        $c = require __DIR__ . '/config.php';
        $p = new PDO("mysql:host={$c['db_host']};dbname={$c['db_name']};charset=utf8mb4", $c['db_user'], $c['db_pass'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false]);
    }
    return $p;
}
function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function user() { return $_SESSION['u'] ?? null; }
function need(...$roles) {
    $u = user();
    if (!$u) { header('Location: login.php'); exit; }
    if ($roles && !in_array($u['role'], $roles)) { http_response_code(403); exit('Akses ditolak'); }
}
function csrf() { return $_SESSION['tok'] ??= bin2hex(random_bytes(16)); }
function tok() { return '<input type="hidden" name="tok" value="' . csrf() . '">'; }
function chk() {
    if (!hash_equals($_SESSION['tok'] ?? '', $_POST['tok'] ?? '')) { http_response_code(400); exit('Token tidak valid'); }
}function head($j) {
    $u = user();
    $m = [['index.php','Beranda',0],['crud.php?t=buku','Buku',0],['crud.php?t=pelanggan','Pelanggan',['admin']],
          ['pesanan.php','Pesanan',0],['checkout.php','Checkout',['admin','operator','pelanggan']],['laporan.php','Laporan',['admin','manajer']]];
    echo '<!doctype html><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>' . h($j) . ' - Toko Buku</title>'
       . '<style>'
       . 'body{font:15px system-ui;margin:0;background:#F9D1D9;color:#2b301c}'
       . 'nav{background:#838F58;padding:10px 20px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px}'
       . '.nav-btn{background:#6d7847;color:#F9D1D9;border:1px solid #F9D1D9;padding:6px 12px;border-radius:6px;cursor:pointer;font-weight:600;font-size:14px}'
       . '.nav-btn:hover{background:#5c663b}'
       . '#nav-links{display:none;width:100%;padding-top:8px;border-top:1px solid rgba(249,209,217,.35)}'
       . '#nav-links.open{display:flex;flex-wrap:wrap;gap:14px}'
       . 'nav a{color:#F9D1D9;font-weight:600;text-decoration:none;padding:4px 0}'
       . 'nav a:hover{text-decoration:underline}'
       . 'main{max-width:1000px;margin:20px auto;padding:0 16px}'
       . 'table{border-collapse:collapse;width:100%;background:#fff}td,th{border:1px solid #d5c2c6;padding:6px 8px;text-align:left}th{background:#eef1e4;color:#2b301c}'
       . 'input,select,button{padding:6px;margin:2px}.p{background:#eef1e4;padding:8px;margin:8px 0}'
       . '</style><nav>';
    if ($u) {
        echo '<button type="button" class="nav-btn" onclick="document.getElementById(\'nav-links\').classList.toggle(\'open\')">&#9776; Menu</button>';
        echo '<a href="logout.php">Keluar (' . h($u['username']) . ')</a>';
        echo '<div id="nav-links">';
        foreach ($m as [$url, $lb, $r]) if (!$r || in_array($u['role'], $r)) echo '<a href="' . h($url) . '">' . $lb . '</a>';
        echo '</div>';
    }
    echo '</nav><main><h2>' . h($j) . '</h2>';
}
function foot() { echo '</main>'; }
