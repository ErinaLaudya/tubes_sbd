-- ============================================================
-- generator.sql : isi data fiktif (Tahap 2)
-- pelanggan 10.000, buku 10.000, pesanan 1.000.000, pembayaran ~920.000
-- Jalankan SETELAH schema.sql dan SEBELUM index.sql / trigger.sql
-- ============================================================
USE tokobuku;
SET @mulai = NOW();
SELECT @mulai AS mulai;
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

-- hitung total harga = jumlah x harga buku
UPDATE pesanan p JOIN buku b ON b.id_buku = p.id_buku
SET p.total_harga = p.jumlah * b.harga;

-- pembayaran hanya untuk pesanan yang tidak dibatalkan
INSERT INTO pembayaran (id_pesanan, metode, tanggal_bayar, jumlah_bayar)
SELECT id_pesanan,
  ELT(INTERVAL(RAND(),0,0.5,0.8),'Transfer Bank','E-Wallet','COD'),
  tanggal_pesan, total_harga
FROM pesanan WHERE status <> 'Dibatalkan';

-- ===== BUKTI untuk laporan =====
SELECT @mulai AS mulai, NOW() AS selesai,
       TIMESTAMPDIFF(SECOND, @mulai, NOW()) AS detik_total;

SELECT 'pelanggan' AS tabel, COUNT(*) AS jumlah FROM pelanggan
UNION ALL SELECT 'buku', COUNT(*) FROM buku
UNION ALL SELECT 'pesanan', COUNT(*) FROM pesanan
UNION ALL SELECT 'pembayaran', COUNT(*) FROM pembayaran;

-- cek tidak ada data yatim (harus 0 semua)
SELECT COUNT(*) AS pesanan_yatim_pelanggan FROM pesanan p
  LEFT JOIN pelanggan c ON c.id_pelanggan = p.id_pelanggan WHERE c.id_pelanggan IS NULL;
SELECT COUNT(*) AS pesanan_yatim_buku FROM pesanan p
  LEFT JOIN buku b ON b.id_buku = p.id_buku WHERE b.id_buku IS NULL;

-- ukuran tabel (Tahap 2 poin 5)
SELECT table_name AS tabel,
       table_rows AS perkiraan_baris,
       ROUND(data_length/1024/1024, 2)  AS data_mb,
       ROUND(index_length/1024/1024, 2) AS index_mb
FROM information_schema.TABLES
WHERE table_schema = 'tokobuku' AND table_type = 'BASE TABLE';
