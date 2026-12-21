USE tokobuku;

CREATE OR REPLACE VIEW v_pelanggan_publik AS
SELECT id_pelanggan, nama, kota, email, tgl_daftar
FROM pelanggan;

CREATE OR REPLACE VIEW v_laporan_omzet AS
SELECT DATE_FORMAT(tanggal_pesan, '%Y-%m') AS bulan,
       COUNT(*) AS jumlah_pesanan,
       SUM(total_harga) AS total_omzet
FROM pesanan
WHERE status = 'Selesai'
GROUP BY DATE_FORMAT(tanggal_pesan, '%Y-%m');

CREATE ROLE IF NOT EXISTS 'r_admin', 'r_operator', 'r_manajer';

GRANT SELECT, INSERT, UPDATE, DELETE ON tokobuku.* TO 'r_admin' WITH GRANT OPTION;

GRANT SELECT, INSERT ON tokobuku.buku TO 'r_operator';
GRANT UPDATE (stok) ON tokobuku.buku TO 'r_operator';
GRANT SELECT ON tokobuku.v_pelanggan_publik TO 'r_operator';
GRANT SELECT ON tokobuku.pesanan TO 'r_operator';
GRANT UPDATE (status) ON tokobuku.pesanan TO 'r_operator';
GRANT SELECT ON tokobuku.pembayaran TO 'r_operator';

GRANT SELECT ON tokobuku.v_laporan_omzet TO 'r_manajer';
GRANT SELECT ON tokobuku.v_pelanggan_publik TO 'r_manajer';
GRANT SELECT ON tokobuku.buku TO 'r_manajer';
GRANT SELECT ON tokobuku.log_audit TO 'r_manajer';

CREATE USER IF NOT EXISTS 'u_admin'@'%' IDENTIFIED BY 'AdminTubes#2026!';
CREATE USER IF NOT EXISTS 'u_operator'@'%' IDENTIFIED BY 'OperatorTubes#2026!';
CREATE USER IF NOT EXISTS 'u_manajer'@'%' IDENTIFIED BY 'ManajerTubes#2026!';

GRANT 'r_admin' TO 'u_admin'@'%';
GRANT 'r_operator' TO 'u_operator'@'%';
GRANT 'r_manajer' TO 'u_manajer'@'%';

SET DEFAULT ROLE 'r_admin' TO 'u_admin'@'%';
SET DEFAULT ROLE 'r_operator' TO 'u_operator'@'%';
SET DEFAULT ROLE 'r_manajer' TO 'u_manajer'@'%';

FLUSH PRIVILEGES;
