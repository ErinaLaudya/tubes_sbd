<?php
require __DIR__ . '/../app/lib.php';
need('admin', 'operator', 'pelanggan');
$u = user(); $pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    chk();
    $idb = (int)($_POST['id_buku'] ?? 0); $jml = (int)($_POST['jumlah'] ?? 0);
    $idp = $u['role'] === 'pelanggan' ? (int)$u['id_pelanggan'] : (int)($_POST['id_pelanggan'] ?? 0);
    $met = in_array($_POST['metode'] ?? '', ['Transfer Bank', 'E-Wallet', 'COD']) ? $_POST['metode'] : 'Transfer Bank';
    $d = db();
    try {
        if ($jml < 1 || $jml > 1000) throw new Exception('Jumlah tidak valid');
        $d->beginTransaction();
        $s = $d->prepare('SELECT harga, stok FROM buku WHERE id_buku=? FOR UPDATE'); $s->execute([$idb]); $bk = $s->fetch();
        if (!$bk) throw new Exception('Buku tidak ditemukan');
        if ($bk['stok'] < $jml) throw new Exception('Stok tidak cukup (sisa ' . $bk['stok'] . ')');
        $total = $bk['harga'] * $jml;
        $d->prepare('UPDATE buku SET stok=stok-? WHERE id_buku=?')->execute([$jml, $idb]);
        $d->prepare("INSERT INTO pesanan (kode_pesanan,id_pelanggan,id_buku,tanggal_pesan,jumlah,total_harga,status) VALUES (?,?,?,CURDATE(),?,?,'Diproses')")
          ->execute(['T' . bin2hex(random_bytes(5)), $idp, $idb, $jml, $total]);
        $id = (int)$d->lastInsertId();
        $d->prepare("UPDATE pesanan SET kode_pesanan=CONCAT('INV',LPAD(id_pesanan,7,'0')) WHERE id_pesanan=?")->execute([$id]);
        $d->prepare('INSERT INTO pembayaran (id_pesanan,metode,tanggal_bayar,jumlah_bayar) VALUES (?,?,CURDATE(),?)')->execute([$id, $met, $total]);
        $d->commit();
        $pesan = "Pesanan #$id berhasil. Total Rp " . number_format($total, 0, ',', '.');
    } catch (Throwable $e) {
        if ($d->inTransaction()) $d->rollBack();
        $pesan = 'Gagal: ' . ($e instanceof PDOException ? 'kesalahan data (periksa ID pelanggan dan buku).' : $e->getMessage());
    }
}
head('Checkout');
if ($pesan) echo '<div class="p">' . h($pesan) . '</div>';
echo '<form method="post">' . tok();
if ($u['role'] !== 'pelanggan') echo '<input type="number" name="id_pelanggan" placeholder="ID pelanggan" required>';
echo '<input type="number" name="id_buku" placeholder="ID buku" required><input type="number" name="jumlah" placeholder="Jumlah" min="1" required>'
   . '<select name="metode"><option>Transfer Bank</option><option>E-Wallet</option><option>COD</option></select><button>Pesan</button></form>';
foot();
