#!/bin/bash
# Setup sekali jalan: MySQL + data 1 juta baris + akun aplikasi + web app.
set -e
cd "$(dirname "$0")"
[ -f .env ] || { cp .env.example .env; echo ">> .env dibuat dari .env.example (ganti isinya kalau perlu)"; }
set -a; source .env; set +a
mkdir -p backup

echo ">> Menyalakan MySQL..."
docker compose up -d mysql
until docker exec tokobuku-mysql mysqladmin ping -h127.0.0.1 -uroot -p"$MYSQL_ROOT_PASSWORD" --silent 2>/dev/null; do sleep 2; done

M="docker exec -i tokobuku-mysql mysql -t -uroot -p$MYSQL_ROOT_PASSWORD"
ada=$(docker exec tokobuku-mysql mysql -N -uroot -p"$MYSQL_ROOT_PASSWORD" 2>/dev/null \
  -e "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='tokobuku' AND table_name='pesanan'")
if [ "$ada" = "0" ]; then
  echo ">> 1/4 schema";                          $M < schema.sql
  echo ">> 2/4 generator (beberapa menit)";      $M < generator.sql
  echo ">> 3/4 index";                           $M < index.sql
  echo ">> 4/4 trigger audit";                   $M < trigger.sql
else
  echo ">> Database sudah terisi, langkah schema/generator dilewati."
fi

echo ">> Membuat akun aplikasi (hak minimal, bukan root)..."
$M <<SQL
CREATE USER IF NOT EXISTS 'app_toko'@'%' IDENTIFIED BY '$APP_DB_PASS';
ALTER USER 'app_toko'@'%' IDENTIFIED BY '$APP_DB_PASS';
GRANT SELECT, INSERT, UPDATE, DELETE ON tokobuku.buku      TO 'app_toko'@'%';
GRANT SELECT, INSERT, UPDATE, DELETE ON tokobuku.pelanggan TO 'app_toko'@'%';
GRANT SELECT, INSERT, UPDATE         ON tokobuku.pesanan   TO 'app_toko'@'%';
GRANT SELECT, INSERT                 ON tokobuku.pembayaran TO 'app_toko'@'%';
GRANT SELECT, INSERT                 ON tokobuku.pengguna  TO 'app_toko'@'%';
SHOW GRANTS FOR 'app_toko'@'%';
SQL

echo ">> Menyalakan aplikasi web..."
docker compose up -d --build app
docker compose exec -T app php /var/www/proyek/buat_akun.php
echo ">> Selesai. Buka http://localhost:8080"
