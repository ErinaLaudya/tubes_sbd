-- ============================================================
-- index.sql : index tambahan (jalankan SETELAH generator.sql)
-- ============================================================
USE tokobuku;
CREATE INDEX idx_pelanggan_kota_lahir ON pelanggan (kota, tanggal_lahir);
CREATE INDEX idx_buku_kategori_harga ON buku (kategori, harga);
CREATE INDEX idx_pesanan_status_tgl ON pesanan (status, tanggal_pesan);
CREATE INDEX idx_pesanan_tanggal ON pesanan (tanggal_pesan);
CREATE UNIQUE INDEX idx_pesanan_kode ON pesanan (kode_pesanan);
-- Tahap 4: index covering untuk laporan 10 buku terlaris (juga melayani FK id_buku)
CREATE INDEX idx_pesanan_buku_status_jml ON pesanan (id_buku, status, jumlah);
ANALYZE TABLE pelanggan, buku, pesanan, pembayaran;

SHOW INDEX FROM pesanan;
