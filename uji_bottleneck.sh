#!/bin/bash
# Mengukur waktu query berat di MySQL (Docker). Jalankan dari folder proyek: ./uji_bottleneck.sh
cd "$(dirname "$0")"
set -a; source .env 2>/dev/null; set +a
M="docker exec -i tokobuku-mysql mysql -uroot -p${MYSQL_ROOT_PASSWORD:-rootpass123} tokobuku -vvv"
ukur() { echo "-- $1"; for i in 1 2 3; do echo "$2" | $M 2>/dev/null | grep -E 'in set' | sed 's/^/     /'; done; }

LAMA_TERLARIS="SELECT b.judul, SUM(p.jumlah) n FROM pesanan p JOIN buku b USING(id_buku) WHERE p.status<>'Dibatalkan' GROUP BY p.id_buku, b.judul ORDER BY n DESC LIMIT 10;"
BARU_TERLARIS="SELECT b.judul, x.n FROM (SELECT id_buku, SUM(jumlah) n FROM pesanan WHERE status<>'Dibatalkan' GROUP BY id_buku ORDER BY n DESC LIMIT 10) x JOIN buku b USING(id_buku) ORDER BY x.n DESC;"
BULANAN="SELECT DATE_FORMAT(tanggal_pesan,'%Y-%m') b, COUNT(*) n, SUM(total_harga) t FROM pesanan WHERE status<>'Dibatalkan' GROUP BY b ORDER BY b;"
DETAIL="p.id_pesanan,p.kode_pesanan,c.nama,bk.judul,p.tanggal_pesan,p.jumlah,p.total_harga,p.status"
LAMA_HAL="SELECT $DETAIL FROM pesanan p JOIN pelanggan c USING(id_pelanggan) JOIN buku bk USING(id_buku) ORDER BY p.id_pesanan DESC LIMIT 26 OFFSET 749975;"
BARU_HAL="SELECT $DETAIL FROM (SELECT p.id_pesanan FROM pesanan p ORDER BY p.id_pesanan DESC LIMIT 26 OFFSET 749975) i JOIN pesanan p ON p.id_pesanan=i.id_pesanan JOIN pelanggan c USING(id_pelanggan) JOIN buku bk USING(id_buku) ORDER BY p.id_pesanan DESC;"

echo "=== Laporan: 10 buku terlaris"
ukur "LAMA (JOIN dulu)" "$LAMA_TERLARIS"
ukur "BARU (agregasi dulu, pakai index idx_pesanan_buku_status_jml)" "$BARU_TERLARIS"
echo "=== Laporan: penjualan per bulan (tidak berubah di SQL, diatasi cache 60 detik di aplikasi)"
ukur "query" "$BULANAN"
echo "=== Pesanan halaman 30000"
ukur "LAMA (OFFSET + JOIN)" "$LAMA_HAL"
ukur "BARU (deferred join)" "$BARU_HAL"
echo; echo "Catatan: kalau 'LAMA' dan 'BARU' terlaris sama cepat, index belum ada. Jalankan ./terapkan_index.sh"
