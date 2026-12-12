<?php
require 'classes.php';
session_start();

if (!isset($_SESSION['parkir'])) {
    $_SESSION['parkir'] = new Parkir(5);
}
$parkir = $_SESSION['parkir'];
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';
    $plat = trim($_POST['plat'] ?? '');

    if ($plat === '') {
        $pesan = "Plat nomor wajib diisi!";
    } else {
        switch ($aksi) {
            case 'masuk':
                $jenis = $_POST['jenis'] ?? '';
                if (Tarif::perJam($jenis) === 0) {
                    $pesan = "Jenis mobil tidak valid!";
                } else {
                    $pesan = $parkir->masuk(new Kendaraan($plat, $jenis));
                }
                break;
            case 'keluar':
                $pesan = $parkir->keluar($plat);
                break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Parkir Mobil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h3 class="mb-3">Sistem Pengelolaan Parkir Mobil</h3>

    <?php if ($pesan !== ''): ?>
        <div class="alert alert-info"><?= htmlspecialchars($pesan) ?></div>
    <?php endif; ?>

    <div class="card mb-4"><div class="card-body">
        <form method="post" class="row g-2">
            <div class="col-md-4">
                <input name="plat" class="form-control" placeholder="Plat (BH 1234 AB)">
            </div>
            <div class="col-md-3">
                <select name="jenis" class="form-select">
                    <option>Mobil Kecil</option>
                    <option>SUV</option>
                    <option>Truk</option>
                </select>
            </div>
            <div class="col-md-5">
                <button name="aksi" value="masuk" class="btn btn-success">Masuk</button>
                <button name="aksi" value="keluar" class="btn btn-danger">Keluar</button>
            </div>
        </form>
    </div></div>

    <h5>Terisi: <?= count($parkir->getDaftar()) ?> / <?= $parkir->getKapasitas() ?></h5>
    <table class="table table-striped bg-white">
        <tr><th>No</th><th>Plat</th><th>Jenis</th><th>Masuk</th><th>Tarif/jam</th></tr>
        <?php $no = 1; foreach ($parkir->getDaftar() as $k): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($k->getPlat()) ?></td>
            <td><?= $k->getJenis() ?></td>
            <td><?= date('H:i', $k->getWaktuMasuk()) ?></td>
            <td>Rp <?= number_format(Tarif::perJam($k->getJenis()), 0, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>