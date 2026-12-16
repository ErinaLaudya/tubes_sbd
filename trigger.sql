-- ============================================================
-- trigger.sql : audit perubahan status pesanan (Tahap 6 poin 9)
-- Jalankan paling akhir, supaya generator tidak jadi lambat.
-- ============================================================
USE tokobuku;
DROP TRIGGER IF EXISTS trg_audit_status;
CREATE TRIGGER trg_audit_status AFTER UPDATE ON pesanan
FOR EACH ROW
  INSERT INTO log_audit (pelaku, tabel, id_data, keterangan)
  SELECT USER(), 'pesanan', NEW.id_pesanan, CONCAT(OLD.status, ' -> ', NEW.status)
  FROM DUAL WHERE OLD.status <> NEW.status;
