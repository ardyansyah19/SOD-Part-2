<?php
require_once 'config.php';

// Jika pengunjung sudah punya sesi tiket aktif, langsung arahkan ke tiket
if (isset($_SESSION['tiket_id'])) {
    header('Location: tiket.php');
    exit;
}

header('Location: register.php');
exit;
