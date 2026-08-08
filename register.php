<?php
require_once 'config.php';

$errors = $_SESSION['errors'] ?? [];
$old    = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registrasi - <?= APP_NAME ?></title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="page">

    <img class="full-img" src="assets/img/hero-banner.png" alt="Sounds of Downtown 2026 - 1&2 Agustus 2026, Surabaya">
    <img class="full-img" src="assets/img/confetti-strip.png" alt="">
    <img class="full-img" src="assets/img/sponsors-strip.png" alt="Sponsor dan partner">
    <img class="full-img" src="assets/img/confetti-strip.png" alt="">

    <div class="bordered-section">
        <h2 class="section-heading">Amankan Tiket Anda<br>Sekarang Juga !!!</h2>

        <?php if (!empty($errors)): ?>
            <div class="alert">
                <ul>
                    <?php foreach ($errors as $err): ?>
                        <li><?= htmlspecialchars($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="form-card">
            <form action="process_register.php" method="POST" autocomplete="off">
                <div class="field">
                    <label for="nik">NIK</label>
                    <input type="text" id="nik" name="nik" inputmode="numeric" maxlength="16"
                           placeholder="16 digit NIK" required
                           value="<?= htmlspecialchars($old['nik'] ?? '') ?>">
                    <small class="hint">Pastikan NIK sesuai KTP, digunakan sebagai kode tiket Anda</small>
                </div>

                <div class="field">
                    <label for="nama_lengkap">Nama Lengkap</label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap"
                           placeholder="Sesuai KTP" required
                           value="<?= htmlspecialchars($old['nama_lengkap'] ?? '') ?>">
                </div>

                <div class="field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email"
                           placeholder="nama@email.com" required
                           value="<?= htmlspecialchars($old['email'] ?? '') ?>">
                </div>

                <div class="day-picker">
                    <label>
                        <input type="radio" name="hari" value="DAY 1" <?= (($old['hari'] ?? '') === 'DAY 1') ? 'checked' : '' ?> required>
                        <div class="day-option"><img src="assets/img/day1.png" alt="DAY 1 - 01 Agustus 2026"></div>
                    </label>
                    <label>
                        <input type="radio" name="hari" value="DAY 2" <?= (($old['hari'] ?? '') === 'DAY 2') ? 'checked' : '' ?> required>
                        <div class="day-option"><img src="assets/img/day2.png" alt="DAY 2 - 02 Agustus 2026"></div>
                    </label>
                </div>

                <button type="submit" class="btn-submit">Cetak Tiket</button>
            </form>
        </div>

        <div class="footer-logo-wrap">
            <img src="assets/img/footer-logo.png" alt="Sounds of Downtown 2026">
        </div>
    </div>

</div>
</body>
</html>
