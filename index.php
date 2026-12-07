<?php
include 'partials/header.php';
include 'koneksi.php';

$totalPeminjaman = mysqli_fetch_assoc(mysqli_query($koneksi, "select count(*) as jml from tb_peminjaman"))['jml'];
$totalDipinjam = mysqli_fetch_assoc(mysqli_query($koneksi, "select count(*) as jml from tb_peminjaman where status='Dipinjam'"))['jml'];
$totalKembali = mysqli_fetch_assoc(mysqli_query($koneksi, "select count(*) as jml from tb_peminjaman where status='Dikembalikan'"))['jml'];

$query = "select * from tb_peminjaman order by id desc limit 6";
$result = mysqli_query($koneksi, $query);
?>
    <div class="main-content py-4 px-4">
        <h2>Dashboard Peminjaman Inventaris Kampus</h2>
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card text-white bg-primary mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Total Peminjaman</h5>
                        <p class="card-text fs-3"><?= $totalPeminjaman ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-warning mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Sedang Dipinjam</h5>
                        <p class="card-text fs-3"><?= $totalDipinjam ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-success mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Sudah Dikembalikan</h5>
                        <p class="card-text fs-3"><?= $totalKembali ?></p>
                    </div>
                </div>
            </div>
        </div>

        <h4>Peminjaman Terbaru</h4>
        <div class="row">
            <?php while ($data = mysqli_fetch_assoc($result)) : ?>
                <div class="col-md-4 mb-4">
                   <div class="card">
                        <div class="card-body">
                            <h5 class="card-title"><?= $data['nama_aset']; ?></h5>
                            <p class="card-text">Kode Aset: <?= $data['kode_aset']; ?></p>
                            <p class="card-text">Peminjam: <?= $data['nama_peminjam']; ?></p>
                            <p class="card-text">Status: <?= $data['status']; ?></p>
                            <a href="detail.php?id=<?= $data['id']; ?>" class="btn btn-primary">Detail</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
    <?php include 'partials/footer.php';
?>
