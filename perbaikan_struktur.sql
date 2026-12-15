USE tokobuku;

SET FOREIGN_KEY_CHECKS = 0;
ALTER TABLE pelanggan
  MODIFY id_pelanggan INT NOT NULL AUTO_INCREMENT,
  ADD COLUMN no_hp VARBINARY(64) NULL AFTER email;
ALTER TABLE buku MODIFY id_buku INT NOT NULL AUTO_INCREMENT;
ALTER TABLE pengguna
  MODIFY password_hash VARCHAR(255) NOT NULL,
  ADD UNIQUE (id_pelanggan);
SET FOREIGN_KEY_CHECKS = 1;

CREATE INDEX idx_pesanan_tanggal ON pesanan (tanggal_pesan);

SHOW CREATE TABLE pelanggan;
SHOW CREATE TABLE pengguna;

SELECT table_name, column_name, column_type, extra
FROM information_schema.columns
WHERE table_schema = 'tokobuku'
  AND ((table_name = 'pelanggan' AND column_name IN ('id_pelanggan','no_hp'))
    OR (table_name = 'buku' AND column_name = 'id_buku')
    OR (table_name = 'pengguna' AND column_name = 'password_hash'));