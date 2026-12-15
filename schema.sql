-- Jalankan di database KOSONG (tanpa DROP/USE; database dipilih saat menjalankan)
CREATE TABLE pelanggan (
  id_pelanggan INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(50) NOT NULL,
  kota VARCHAR(30) NOT NULL,
  tanggal_lahir DATE NOT NULL,
  email VARCHAR(60) NOT NULL UNIQUE,
  no_hp VARBINARY(64) NULL,          -- diisi terenkripsi oleh backend (Tahap 6)
  tgl_daftar DATE NOT NULL
);

CREATE TABLE buku (
  id_buku INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(80) NOT NULL,
  kategori VARCHAR(30) NOT NULL,
  penerbit VARCHAR(40) NOT NULL,
  harga INT NOT NULL CHECK (harga > 0),
  tahun_terbit INT NOT NULL,
  stok INT NOT NULL CHECK (stok >= 0)
);

CREATE TABLE pesanan (
  id_pesanan INT AUTO_INCREMENT PRIMARY KEY,
  kode_pesanan VARCHAR(12) NOT NULL,
  id_pelanggan INT NOT NULL,
  id_buku INT NOT NULL,
  tanggal_pesan DATE NOT NULL,
  jumlah INT NOT NULL CHECK (jumlah > 0),
  total_harga INT NOT NULL,
  status VARCHAR(15) NOT NULL
    CHECK (status IN ('Diproses','Dikirim','Selesai','Dibatalkan')),
  CONSTRAINT fk_pesanan_pelanggan FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan),
  CONSTRAINT fk_pesanan_buku FOREIGN KEY (id_buku) REFERENCES buku(id_buku)
);

CREATE TABLE pembayaran (
  id_pembayaran INT AUTO_INCREMENT PRIMARY KEY,
  id_pesanan INT NOT NULL UNIQUE,
  metode VARCHAR(20) NOT NULL,
  tanggal_bayar DATE NOT NULL,
  jumlah_bayar INT NOT NULL CHECK (jumlah_bayar > 0),
  FOREIGN KEY (id_pesanan) REFERENCES pesanan(id_pesanan)
);

CREATE TABLE pengguna (
  id_pengguna INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,   -- bcrypt/argon2, dibuat oleh backend
  role VARCHAR(10) NOT NULL CHECK (role IN ('admin','operator','manajer','pelanggan')),
  id_pelanggan INT NULL UNIQUE,          -- satu akun per pelanggan; staf boleh NULL
  FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan)
);

CREATE TABLE log_audit (
  id_log BIGINT AUTO_INCREMENT PRIMARY KEY,
  waktu DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  pelaku VARCHAR(100) NOT NULL,
  tabel VARCHAR(30) NOT NULL,
  id_data INT NOT NULL,
  keterangan VARCHAR(255) NOT NULL
);

CREATE TRIGGER trg_audit_status AFTER UPDATE ON pesanan
FOR EACH ROW
  INSERT INTO log_audit (pelaku, tabel, id_data, keterangan)
  SELECT USER(), 'pesanan', NEW.id_pesanan, CONCAT(OLD.status, ' -> ', NEW.status)
  FROM DUAL WHERE OLD.status <> NEW.status;
