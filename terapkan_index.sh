#!/bin/bash
# Untuk database yang SUDAH terisi sebelum paket ini: pasang index baru Tahap 4 (3 sampai 10 detik).
cd "$(dirname "$0")"
set -a; source .env 2>/dev/null; set +a
docker exec -i tokobuku-mysql mysql -uroot -p"${MYSQL_ROOT_PASSWORD:-rootpass123}" tokobuku -e \
 "CREATE INDEX idx_pesanan_buku_status_jml ON pesanan (id_buku, status, jumlah); ANALYZE TABLE pesanan;" 2>&1 | grep -v Warning
echo "Index idx_pesanan_buku_status_jml terpasang."
