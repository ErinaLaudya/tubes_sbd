<?php
require __DIR__ . '/../app/lib.php';
need();
$u = user();
$bisaUbah = in_array($u['role'], ['admin', 'operator'], true);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $bisaUbah) {
    chk();
    $id = (int)($_POST['id_pesanan'] ?? 0);
    $statusBaru = $_POST['status_baru'] ?? '';
    if ($id > 0 && in_array($statusBaru, ['Diproses', 'Dikirim', 'Selesai', 'Dibatalkan'], true)) {
        $upd = db()->prepare('UPDATE pesanan SET status = ? WHERE id_pesanan = ?');
        $upd->execute([$statusBaru, $id]);
    }
    header('Location: ?' . http_build_query($_GET));
    exit;
}

$st = $_GET['status'] ?? ''; $dari = $_GET['dari'] ?? ''; $smp = $_GET['sampai'] ?? ''; $kode = trim($_GET['kode'] ?? '');
$hal = max(1, (int)($_GET['p'] ?? 1)); $per = 25;
$w = []; $b = [];
if ($u['role'] === 'pelanggan') { $w[] = 'p.id_pelanggan=?'; $b[] = $u['id_pelanggan']; }
if ($st !== '') { $w[] = 'p.status=?'; $b[] = $st; }
if ($dari !== '') { $w[] = 'p.tanggal_pesan>=?'; $b[] = $dari; }
if ($smp !== '') { $w[] = 'p.tanggal_pesan<=?'; $b[] = $smp; }
if ($kode !== '') { $w[] = 'p.kode_pesanan LIKE ?'; $b[] = $kode . '%'; }

// Tahap 4: deferred join. Cari dulu 26 id di index (murah, tanpa JOIN), baru ambil detail untuk 26 baris itu saja.
// Tanpa ini, OFFSET besar membuat MySQL melakukan JOIN untuk ratusan ribu baris yang dibuang.
$sql = 'SELECT p.id_pesanan,p.kode_pesanan,c.nama,bk.judul,p.tanggal_pesan,p.jumlah,p.total_harga,p.status'
     . ' FROM (SELECT p.id_pesanan FROM pesanan p' . ($w ? ' WHERE ' . implode(' AND ', $w) : '')
     . ' ORDER BY p.id_pesanan DESC LIMIT ' . ($per + 1) . ' OFFSET ' . (($hal - 1) * $per) . ') i'
     . ' JOIN pesanan p ON p.id_pesanan = i.id_pesanan JOIN pelanggan c USING(id_pelanggan) JOIN buku bk USING(id_buku)'
     . ' ORDER BY p.id_pesanan DESC';
$s = db()->prepare($sql); $s->execute($b);
$rows = $s->fetchAll(); $ada = count($rows) > $per; $rows = array_slice($rows, 0, $per);
head('Pesanan');
echo '<form method="get"><select name="status">';
foreach (['' => 'Semua status', 'Diproses' => 'Diproses', 'Dikirim' => 'Dikirim', 'Selesai' => 'Selesai', 'Dibatalkan' => 'Dibatalkan'] as $k => $l)
    echo '<option value="' . $k . '"' . ($k === $st ? ' selected' : '') . '>' . $l . '</option>';
echo '</select> Dari <input type="date" name="dari" value="' . h($dari) . '"> Sampai <input type="date" name="sampai" value="' . h($smp) . '"> <input name="kode" placeholder="Kode (INV...)" value="' . h($kode) . '"><button>Cari</button></form>';
echo '<table><tr><th>Kode</th><th>Pelanggan</th><th>Buku</th><th>Tanggal</th><th>Jml</th><th>Total</th><th>Status</th></tr>';
foreach ($rows as $r) {
    echo '<tr><td>' . h($r['kode_pesanan']) . '</td><td>' . h($r['nama']) . '</td><td>' . h($r['judul']) . '</td><td>' . h($r['tanggal_pesan']) . '</td><td>' . h($r['jumlah']) . '</td><td>' . number_format($r['total_harga'], 0, ',', '.') . '</td><td>';
    if ($bisaUbah) {
        echo '<form method="post" style="display:inline">' . tok() . '<input type="hidden" name="id_pesanan" value="' . (int)$r['id_pesanan'] . '"><select name="status_baru">';
        foreach (['Diproses', 'Dikirim', 'Selesai', 'Dibatalkan'] as $opt)
            echo '<option value="' . $opt . '"' . ($opt === $r['status'] ? ' selected' : '') . '>' . $opt . '</option>';
        echo '</select> <button>Ubah</button></form>';
    } else {
        echo h($r['status']);
    }
    echo '</td></tr>';
}
echo '</table><p>Halaman ' . $hal;
if ($hal > 1) echo ' <a href="?' . h(http_build_query(array_merge($_GET, ['p' => $hal - 1]))) . '">&laquo; Sebelumnya</a>';
if ($ada) echo ' <a href="?' . h(http_build_query(array_merge($_GET, ['p' => $hal + 1]))) . '">Berikutnya &raquo;</a>';
echo '</p>';
foot();