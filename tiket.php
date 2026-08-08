<?php
require_once 'config.php';

if (!isset($_SESSION['tiket_id'])) {
    header('Location: register.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM peserta WHERE id = ?");
$stmt->execute([$_SESSION['tiket_id']]);
$data = $stmt->fetch();

if (!$data) {
    unset($_SESSION['tiket_id']);
    header('Location: register.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tiket Anda - <?= APP_NAME ?></title>
<link rel="stylesheet" href="assets/css/style.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/JsBarcode/3.11.5/JsBarcode.all.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
</head>
<body>
<div class="page">

    <div class="bordered-section">
        <h2 class="section-heading">Amankan Tiket Anda<br>Sekarang Juga !!!</h2>

        <div class="ticket-wrap">
            <div class="ticket-stage" id="ticket-capture">
                <img class="frame" src="assets/img/ticket-frame.png" alt="">

                <div class="t-logo"><img src="assets/img/ticket-logo.png" alt="Sounds of Downtown 2026"></div>

                <div class="t-field t-nik"><?= htmlspecialchars($data['nik']) ?></div>
                <div class="t-field t-nama"><?= htmlspecialchars(strtoupper($data['nama_lengkap'])) ?></div>
                <div class="t-field t-email"><?= htmlspecialchars($data['email']) ?></div>

                <div class="t-day">
                    <span class="d1"><?= htmlspecialchars($data['hari']) ?></span>
                    <span class="d2"><?= htmlspecialchars($data['tanggal_hari']) ?></span>
                </div>

                <div class="t-barcode"><svg id="barcode"></svg></div>
                <div class="t-code"><?= htmlspecialchars($data['kode_tiket']) ?></div>
            </div>

            <button class="btn-download" id="downloadBtn" type="button">Download Tiket</button>
            <a href="logout_tiket.php" class="btn-link">Daftar peserta lain</a>
        </div>
    </div>

    <img class="full-img" src="assets/img/confetti-strip.png" alt="">
    <img class="full-img" src="assets/img/sponsors-strip.png" alt="Sponsor dan partner">

</div>

<script>
    JsBarcode("#barcode", "<?= htmlspecialchars($data['kode_tiket']) ?>", {
        format: "CODE128",
        lineColor: "#2c1250",
        width: 2,
        height: 60,
        displayValue: false,
        margin: 0
    });

    document.getElementById('downloadBtn').addEventListener('click', function () {
        const ticket = document.getElementById('ticket-capture');
        html2canvas(ticket, { backgroundColor: null, scale: 2 }).then(function (canvas) {
            const link = document.createElement('a');
            link.download = 'tiket-sod2026-<?= htmlspecialchars($data['kode_tiket']) ?>.png';
            link.href = canvas.toDataURL('image/png');
            link.click();
        });
    });
</script>
</body>
</html>
