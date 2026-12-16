<?php
if (PHP_SAPI !== 'cli') {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

function db(): PDO {
    static $p = null;
    if (!$p) {
        $c = require __DIR__ . '/config.php';
        $p = new PDO(
            "mysql:host={$c['db_host']};dbname={$c['db_name']};charset=utf8mb4",
            $c['db_user'],
            $c['db_pass'],
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
    }
    return $p;
}

// kunci enkripsi AES untuk kolom sensitif (no_hp). Diambil dari environment variable, TIDAK ditulis di kode.
function kunci(): string {
    $k = (require __DIR__ . '/config.php')['kunci_aes'] ?? '';
    if (strlen($k) < 16) { http_response_code(500); exit('KUNCI_AES belum diatur (min. 16 karakter)'); }
    return $k;
}

// Cache berbasis file untuk query berat (mis. laporan 1 juta baris). Data boleh basi maksimal $ttl detik.
// Hanya satu proses yang menghitung ulang; proses lain memakai data lama (mencegah banyak query berat bersamaan).
function cache_ambil(string $kunci, int $ttl, callable $hitung): array {
    $f = sys_get_temp_dir() . '/tokobuku_' . preg_replace('/[^a-z0-9_]/', '', $kunci) . '.json';
    $baca = function () use ($f) {
        $d = is_file($f) ? json_decode((string)@file_get_contents($f), true) : null;
        return is_array($d) ? $d : null;
    };
    if (is_file($f) && time() - filemtime($f) < $ttl && ($d = $baca()) !== null) return $d;
    $kf = @fopen($f . '.lock', 'c');
    if (!$kf) return $hitung();
    if (!flock($kf, LOCK_EX | LOCK_NB)) {
        if (($d = $baca()) !== null) { fclose($kf); return $d; }   // ada proses lain yang menghitung, pakai data lama
        flock($kf, LOCK_EX);                                        // belum ada data sama sekali: tunggu hasilnya
        if (($d = $baca()) !== null) { flock($kf, LOCK_UN); fclose($kf); return $d; }
    }
    $data = $hitung();
    $tmp = $f . '.' . getmypid();
    file_put_contents($tmp, json_encode($data));
    rename($tmp, $f);
    flock($kf, LOCK_UN); fclose($kf);
    return $data;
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
    if (!hash_equals($_SESSION['tok'] ?? '', $_POST['tok'] ?? '')) {
        http_response_code(400);
        exit('Token tidak valid');
    }
}

function head($j) {
    $u = user();
    $m = [
        ['index.php', 'Beranda', 0],
        ['crud.php?t=buku', 'Buku', 0],
        ['crud.php?t=pelanggan', 'Pelanggan', ['admin']],
        ['pesanan.php', 'Pesanan', 0],
        ['checkout.php', 'Checkout', ['admin', 'operator', 'pelanggan']],
        ['profil.php', 'Profil', ['pelanggan']],
        ['laporan.php', 'Laporan', ['admin', 'manajer']],
    ];

    echo '<!doctype html><html lang="id"><head><meta charset="utf-8">'
       . '<meta name="viewport" content="width=device-width,initial-scale=1">'
       . '<title>' . h($j) . ' - Toko Buku</title>'
       . '<link rel="stylesheet" href="assets/style.css">'
       . '</head><body' . (!$u ? ' class="auth-page"' : '') . '>';

    echo '<header class="topbar"><div class="topbar-left">';
    if ($u) {
        echo '<button type="button" id="menuToggle" class="menu-toggle">&#9776; Menu</button>';
    }
    echo '<a href="index.php" class="brand">Toko Buku</a></div>';

    if ($u) {
        echo '<div class="user-pill">'
           . '<span>Halo, <b>' . h($u['username']) . '</b></span>'
           . '<a href="logout.php" class="logout-btn">Keluar</a>'
           . '</div>';
    }
    echo '</header>';

    if ($u) {
        echo '<div id="drawerBackdrop" class="drawer-backdrop"></div>'
           . '<aside id="sidebarDrawer" class="sidebar-drawer">'
           . '<div class="drawer-header"><strong>Navigasi Fitur</strong>'
           . '<button type="button" id="drawerClose" class="drawer-close">&times;</button></div>'
           . '<nav class="drawer-nav">';
        foreach ($m as [$url, $lb, $r]) {
            if (!$r || in_array($u['role'], $r)) {
                echo '<a href="' . h($url) . '">' . h($lb) . '</a>';
            }
        }
        echo '</nav></aside>';
    }

    echo '<main><div class="page-header"><h2>' . h($j) . '</h2></div>';
}

function foot() {
    echo '</main>'
       . '<footer>&copy; ' . date('Y') . ' Toko Buku &mdash; Copyright by <b>Kelompok 11</b></footer>'
       . '<script src="assets/app.js"></script>'
       . '</body></html>';
}
