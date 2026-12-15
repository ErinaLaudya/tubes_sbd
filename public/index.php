<?php
require __DIR__ . '/../app/lib.php';
need();
head('Beranda');
echo '<p>Halo, <b>' . h(user()['username']) . '</b> (role: ' . h(user()['role']) . '). Pilih menu di atas.</p>';
foot();
