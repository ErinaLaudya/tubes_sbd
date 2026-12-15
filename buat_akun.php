<?php
require __DIR__ . '/app/lib.php';
$a = [['admin', 'admin123', 'admin', null], ['operator', 'operator123', 'operator', null], ['manajer', 'manajer123', 'manajer', null], ['pelanggan1', 'pelanggan123', 'pelanggan', 1]];
$s = db()->prepare('INSERT IGNORE INTO pengguna (username,password_hash,role,id_pelanggan) VALUES (?,?,?,?)');
foreach ($a as [$u, $p, $r, $i]) $s->execute([$u, password_hash($p, PASSWORD_DEFAULT), $r, $i]);
echo "Selesai\n";
