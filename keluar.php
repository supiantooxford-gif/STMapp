<?php
require_once __DIR__ . '/inc/init.php';

if (user_saat_ini()) {
    catat_admin('keluar', 'Keluar dari panel');
}
$_SESSION = [];
if (session_status() === PHP_SESSION_ACTIVE) {
    session_destroy();
}
redirect('masuk.php');
