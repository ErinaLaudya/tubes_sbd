<?php
require __DIR__ . '/../app/lib.php';
need();
$u = user();
head('Beranda');

$menus = [
    [
        'pesanan.php',
        'Pesanan',
        'Pantau daftar transaksi dan perbarui status pengiriman pesanan.',
        0,
        '<svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>'
    ],
    [
        'crud.php?t=buku',
        'Buku',
        'Jelajahi dan kelola katalog buku, harga, serta ketersediaan stok.',
        0,
        '<svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>'
    ],
    [
        'checkout.php',
        'Checkout',
        'Buat pesanan buku baru dengan perhitungan total otomatis.',
        ['admin', 'operator', 'pelanggan'],
        '<svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>'
    ],
    [
        'crud.php?t=pelanggan',
        'Pelanggan',
        'Kelola data anggota dan informasi kontak pelanggan toko.',
        ['admin'],
        '<svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>'
    ],
    [
        'profil.php',
        'Profil',
        'Lihat data akun dan perbarui nomor HP (tersimpan terenkripsi).',
        ['pelanggan'],
        '<svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>'
    ],
    [
        'laporan.php',
        'Laporan',
        'Tinjau ringkasan pendapatan dan rekap performa penjualan.',
        ['admin', 'manajer'],
        '<svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>'
    ],
];
?>

<div class="hero-card">
  <div>
    <h3>Selamat Datang, <?= h($u['username']) ?>!</h3>
    <p></p>
  </div>
  <input type="text" id="quickSearch" class="search-box" placeholder="Cari fitur cepat...">
</div>

<div class="menu-grid">
  <?php foreach ($menus as [$url, $label, $desc, $roles, $icon]): ?>
    <?php if (!$roles || in_array($u['role'], $roles)): ?>
      <a href="<?= h($url) ?>" class="menu-card">
        <div class="card-icon"><?= $icon ?></div>
        <div class="card-body">
          <strong><?= h($label) ?></strong>
          <span><?= h($desc) ?></span>
        </div>
      </a>
    <?php endif; ?>
  <?php endforeach; ?>
</div>

<?php foot(); ?>
