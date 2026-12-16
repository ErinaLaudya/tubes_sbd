<?php
require __DIR__ . '/../app/lib.php';
head('Demo SQL Injection');
$payload = "zzz' UNION SELECT id_pengguna, username, password_hash, role, 0, 0, 0 FROM pengguna -- ";
?>
<p>Dua halaman pencarian buku yang sama, beda cara menyusun query.</p>
<ol>
  <li><a href="buku_rentan.php">Versi rentan</a> (query digabung dengan string)</li>
  <li><a href="buku_aman.php">Versi aman</a> (prepared statement)</li>
</ol>
<p>Coba tempel payload ini di kedua halaman (ada satu spasi setelah tanda <code>--</code>):</p>
<pre><?= h($payload) ?></pre>
<p>Di versi rentan, kolom judul dan kategori berisi username dan hash password dari tabel <code>pengguna</code>. Di versi aman, hasilnya kosong.</p>
<?php foot();
