<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit;
}

$nik   = trim($_POST['nik'] ?? '');
$nama  = trim($_POST['nama_lengkap'] ?? '');
$email = trim($_POST['email'] ?? '');
$hari  = trim($_POST['hari'] ?? '');

$errors = [];

if (!preg_match('/^\d{16}$/', $nik)) {
    $errors[] = 'NIK harus terdiri dari tepat 16 digit angka.';
}
if ($nama === '' || mb_strlen($nama) < 3) {
    $errors[] = 'Nama lengkap wajib diisi (minimal 3 karakter).';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Format email tidak valid.';
}
if (!in_array($hari, ['DAY 1', 'DAY 2'], true)) {
    $errors[] = 'Silakan pilih hari kehadiran.';
}

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old']    = $_POST;
    header('Location: register.php');
    exit;
}

$tanggal_hari = $hari === 'DAY 1' ? '01 Agustus 2026' : '02 Agustus 2026';

try {
    // Cegah NIK ganda
    $check = $pdo->prepare("SELECT id FROM peserta WHERE nik = ?");
    $check->execute([$nik]);
    $existing = $check->fetch();

    if ($existing) {
        // NIK sudah pernah daftar -> langsung tampilkan tiket yang sudah ada
        $_SESSION['tiket_id'] = $existing['id'];
        header('Location: tiket.php');
        exit;
    }

    $stmt = $pdo->prepare(
        "INSERT INTO peserta (nik, nama_lengkap, email, hari, tanggal_hari, kode_tiket)
         VALUES (?, ?, ?, ?, ?, ?)"
    );
    // kode_tiket menggunakan NIK sebagai identitas unik tiket (sesuai contoh desain)
    $stmt->execute([$nik, $nama, $email, $hari, $tanggal_hari, $nik]);

    $_SESSION['tiket_id'] = $pdo->lastInsertId();
    unset($_SESSION['errors'], $_SESSION['old']);

    header('Location: tiket.php');
    exit;

} catch (PDOException $e) {
    $_SESSION['errors'] = ['Terjadi kesalahan pada server: ' . $e->getMessage()];
    $_SESSION['old']    = $_POST;
    header('Location: register.php');
    exit;
}
