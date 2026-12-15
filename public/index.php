<?php
require __DIR__ . '/../app/lib.php';
need();
$u = user();
head('Beranda');

$menus = [
    ['pesanan.php', 'Pesanan', 'Lihat & kelola status pesanan', 0],
    ['crud.php?t=buku', 'Buku', 'Kelola daftar katalog buku', 0],
    ['checkout.php', 'Checkout', 'Buat transaksi pesanan baru', ['admin', 'operator', 'pelanggan']],
    ['crud.php?t=pelanggan', 'Pelanggan', 'Kelola data pelanggan', ['admin']],
    ['laporan.php', 'Laporan', 'Lihat ringkasan penjualan', ['admin', 'manajer']],
];
?>

<style>
.menu-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px;margin-top:16px}
.menu-card{display:block;background:#fff;border:2px solid #838F58;border-radius:10px;padding:16px;text-decoration:none;color:#2b301c;box-shadow:0 3px 8px rgba(0,0,0,.06);transition:.15s}
.menu-card:hover{background:#838F58;color:#F9D1D9;transform:translateY(-2px)}
.menu-card strong{display:block;font-size:17px;margin-bottom:4px}
.menu-card span{font-size:13px;opacity:.85}
</style>

<p>Halo, <b><?= h($u['username']) ?></b>!</p>

<div class="menu-grid">
  <?php foreach ($menus as [$url, $label, $desc, $roles]): ?>
    <?php if (!$roles || in_array($u['role'], $roles)): ?>
      <a href="<?= h($url) ?>" class="menu-card">
        <strong><?= h($label) ?></strong>
        <span><?= h($desc) ?></span>
      </a>
    <?php endif; ?>
  <?php endforeach; ?>
</div>

<?php foot(); ?>
