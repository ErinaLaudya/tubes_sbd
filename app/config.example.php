<?php
// Semua rahasia dibaca dari environment variable (lihat .env / docker-compose.yml).
// Aplikasi TIDAK memakai root: akun 'app_toko' dengan hak minimal.
return [
    'db_host'   => getenv('DB_HOST') ?: '127.0.0.1',
    'db_name'   => getenv('DB_NAME') ?: 'tokobuku',
    'db_user'   => getenv('DB_USER') ?: 'app_toko',
    'db_pass'   => getenv('DB_PASS') ?: 'rahasia123',
    'kunci_aes' => getenv('KUNCI_AES') ?: '',
];