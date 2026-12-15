-- Jalankan sekali, setelah schema.sql
SELECT NOW() AS mulai;
SET SESSION cte_max_recursion_depth = 1000000;

INSERT INTO pelanggan (id_pelanggan, nama, kota, tanggal_lahir, email, tgl_daftar)
WITH RECURSIVE n(i) AS (SELECT 1 UNION ALL SELECT i+1 FROM n WHERE i < 10000)
SELECT i, CONCAT('Pelanggan ', i),
  ELT(1+FLOOR(POW(RAND(),2)*10),'Surabaya','Jakarta','Bandung','Semarang','Yogyakarta',
      'Malang','Medan','Makassar','Denpasar','Palembang'),
  DATE_ADD('1990-01-01', INTERVAL FLOOR(RAND()*7300) DAY),
  CONCAT('pelanggan', i, '@contoh.com'),
  DATE_ADD('2022-01-01', INTERVAL FLOOR(RAND()*1095) DAY)
FROM n;

INSERT INTO buku (id_buku, judul, kategori, penerbit, harga, tahun_terbit, stok)
WITH RECURSIVE n(i) AS (SELECT 1 UNION ALL SELECT i+1 FROM n WHERE i < 10000)
SELECT i, CONCAT('Buku ', i),
  ELT(1+FLOOR(POW(RAND(),2)*8),'Novel','Teknologi','Pendidikan','Komik',
      'Bisnis','Sejarah','Agama','Kesehatan'),
  ELT(1+FLOOR(RAND()*5),'Gramedia','Erlangga','Mizan','Andi','Informatika'),
  50000 + FLOOR(RAND()*150)*1000,
  2010 + FLOOR(RAND()*16),
  FLOOR(RAND()*200)
FROM n;

-- pelanggan & buku bernomor kecil lebih laris; Juli dan Desember lebih ramai
INSERT INTO pesanan (id_pesanan, kode_pesanan, id_pelanggan, id_buku,
                     tanggal_pesan, jumlah, total_harga, status)
WITH RECURSIVE n(i) AS (SELECT 1 UNION ALL SELECT i+1 FROM n WHERE i < 1000000)
SELECT i, CONCAT('INV', LPAD(i,7,'0')),
  1 + FLOOR(POW(RAND(),2)*10000),
  1 + FLOOR(POW(RAND(),2)*10000),
  IF(RAND() < 0.25,
     DATE_ADD(ELT(1+FLOOR(RAND()*3),'2025-07-01','2025-12-01','2026-07-01'),
              INTERVAL FLOOR(RAND()*31) DAY),
     DATE_ADD('2025-01-01', INTERVAL FLOOR(RAND()*699) DAY)),
  ELT(INTERVAL(RAND(),0,0.5,0.8,0.95),1,2,3,5),
  0,
  ELT(INTERVAL(RAND(),0,0.7,0.82,0.92),'Selesai','Dikirim','Diproses','Dibatalkan')
FROM n;

UPDATE pesanan p JOIN buku b ON b.id_buku = p.id_buku
SET p.total_harga = p.jumlah * b.harga;

INSERT INTO pembayaran (id_pesanan, metode, tanggal_bayar, jumlah_bayar)
SELECT id_pesanan,
  ELT(INTERVAL(RAND(),0,0.5,0.8),'Transfer Bank','E-Wallet','COD'),
  tanggal_pesan, total_harga
FROM pesanan WHERE status <> 'Dibatalkan';

SELECT NOW() AS selesai;
SELECT 'pelanggan' AS tabel, COUNT(*) AS jumlah FROM pelanggan
UNION ALL SELECT 'buku', COUNT(*) FROM buku
UNION ALL SELECT 'pesanan', COUNT(*) FROM pesanan
UNION ALL SELECT 'pembayaran', COUNT(*) FROM pembayaran;
