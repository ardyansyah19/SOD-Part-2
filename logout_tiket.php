<?php
require_once 'config.php';

// Hanya menghapus sesi tiket saat ini (bukan menghapus data dari database)
unset($_SESSION['tiket_id']);

header('Location: register.php');
exit;
