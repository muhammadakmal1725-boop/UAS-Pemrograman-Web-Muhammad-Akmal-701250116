<?php
session_start();
require_once 'TiketBioskop.php';

// Siapkan array session untuk menyimpan riwayat transaksi
if (!isset($_SESSION['riwayat_tiket'])) {
    $_SESSION['riwayat_tiket'] = [];
}

// Fitur reset riwayat
if (isset($_GET['reset'])) {
    $_SESSION['riwayat_tiket'] = [];
    header("Location: index.php");
    exit;
}

$error = "";
$sukses = "";

// Proses saat tombol Pesan Tiket diklik
if (isset($_POST['pesan'])) {
    // Membuat Object dari class TiketBioskop
    $tiket = new TiketBioskop(
        $_POST['nama'],
        $_POST['film'],
        $_POST['studio'],
        $_POST['hari'],
        $_POST['jumlah']
    );

    // Jalankan validasi dari Object
    $pesanError = $tiket->validasi();

    if ($pesanError !== "") {
        $error = $pesanError;
    } else {
        // Simpan hasil olahan Object ke dalam Session
        $_SESSION['riwayat_tiket'][] = $tiket->getDataTiket();
        $sukses = "Tiket berhasil dipesan!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Tiket Bioskop - UAS Pemrograman Web 2</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark mb-4 shadow-sm">
    <div class="container">
        <span class="navbar-brand fw-bold">CineTix — Sistem Tiket Bioskop</span>
        <span class="text-light small">Muhammad Akmal (701250116)</span>
    </div>
</nav>

<div class="container mb-5">
    <div class="row g-4">
        <!-- Form Input Pemesanan -->
        <div class="col-md-5">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white fw-semibold">
                    Form Pemesanan Tiket
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">Nama Pembeli</label>
                            <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Pilih Film</label>
                            <select name="film" class="form-select">
                                <option value="Avengers: Doomsday">Avengers: Doomsday</option>
                                <option value="Interstellar Re-Release">Interstellar Re-Release</option>
                                <option value="Agak Laen 2">Agak Laen 2</option>
                                <option value="Spider-Man: Beyond">Spider-Man: Beyond</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jenis Studio</label>
                            <select name="studio" class="form-select">
                                <option value="Reguler">Reguler (Rp40.000)</option>
                                <option value="Premiere">Premiere (Rp75.000)</option>
                                <option value="IMAX">IMAX (Rp90.000)</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Hari Tayang</label>
                            <select name="hari" class="form-select">
                                <option value="Weekday">Weekday (Senin–Jumat)</option>
                                <option value="Weekend">Weekend (Sabtu–Minggu +Rp10.000)</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jumlah Tiket (Diskon 10% min. 5 tiket)</label>
                            <input type="number" name="jumlah" class="form-control" placeholder="1 - 10">
                        </div>

                        <button type="submit" name="pesan" class="btn btn-primary w-100">
                            Pesan Tiket
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Area Output & Riwayat -->
        <div class="col-md-7">
            <!-- Pesan Error / Sukses -->
            <?php if ($error !== ""): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <?php if ($sukses !== ""): ?>
                <div class="alert alert-success"><?= htmlspecialchars($sukses); ?></div>
            <?php endif; ?>

            <!-- Tabel Riwayat Pemesanan -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">Daftar E-Tiket Terpesan</span>
                    <a href="?reset=1" class="btn btn-sm btn-outline-light">Reset</a>
                </div>
                <div class="card-body">
                    <?php if (empty($_SESSION['riwayat_tiket'])): ?>
                        <p class="text-muted text-center my-3">Belum ada transaksi tiket.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped align-middle small">
                                <thead class="table-secondary">
                                    <tr>
                                        <th>No</th>
                                        <th>Pembeli & Film</th>
                                        <th>Detail</th>
                                        <th>Kursi</th>
                                        <th>Total Bayar</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; ?>
                                    <?php foreach ($_SESSION['riwayat_tiket'] as $item): ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td>
                                                <strong><?= htmlspecialchars($item['nama']); ?></strong><br>
                                                <?= htmlspecialchars($item['film']); ?>
                                            </td>
                                            <td>
                                                <?= $item['studio']; ?> (<?= $item['hari']; ?>)<br>
                                                <?= $item['jumlah']; ?> tiket × Rp<?= number_format($item['harga_satuan'], 0, ',', '.'); ?>
                                                <?php if ($item['diskon'] > 0): ?>
                                                    <br><span class="badge bg-success">Diskon: -Rp<?= number_format($item['diskon'], 0, ',', '.'); ?></span>
                                                <?php endif; ?>
                                            </td>
                                            <td><span class="badge bg-primary"><?= $item['kursi']; ?></span></td>
                                            <td class="fw-bold text-primary">
                                                Rp<?= number_format($item['total'], 0, ',', '.'); ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>