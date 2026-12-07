<?php

include 'partials/header.php';
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "SELECT * FROM tb_peminjaman WHERE id=$id";
    $result = mysqli_query($koneksi, $query);
    if (mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
    } else {
        echo "<script>alert('Data tidak ditemukan!'); window.location.href='peminjaman.php';</script>";
        exit();
    }
} else {
    echo "<script>alert('ID tidak ditemukan!'); window.location.href='peminjaman.php';</script>";
    exit();
}

?>
    <div class="main-content py-4">
        <div class="container-fluid">
        <h2 class="mb-4">Detail Peminjaman Inventaris Kampus</h2>
        <div class="card" style="max-width: 760px;">
            <div class="row g-0">
                <div class="col-md-4">
                    <?php if (!empty($data['foto'])) : ?>
                        <img src="uploads/<?= $data['foto']; ?>" alt="Foto Bukti" class="img-fluid rounded-start h-100" style="object-fit: cover;">
                    <?php else : ?>
                        <div class="h-100 d-flex align-items-center justify-content-center bg-light rounded-start text-muted" style="min-height: 220px;">
                            Tidak ada foto
                        </div>
                    <?php endif; ?>
                </div>
                <div class="col-md-8">
                    <div class="card-body">
                        <span class="badge <?= $data['status'] === 'Dipinjam' ? 'bg-warning text-dark' : 'bg-success' ?> mb-3"><?= $data['status']; ?></span>
                        <table class="table table-borderless table-sm mb-3">
                            <tr><th width="140">Kode Aset</th><td><?= $data['kode_aset']; ?></td></tr>
                            <tr><th>Nama Aset</th><td><?= $data['nama_aset']; ?></td></tr>
                            <tr><th>Kategori</th><td><?= $data['kategori']; ?></td></tr>
                            <tr><th>Peminjam</th><td><?= $data['nama_peminjam']; ?></td></tr>
                            <tr><th>Tgl Pinjam</th><td><?= $data['tanggal_pinjam']; ?></td></tr>
                            <tr><th>Tgl Kembali</th><td><?= $data['tanggal_kembali'] ?? '-'; ?></td></tr>
                            <tr><th>Keterangan</th><td><?= $data['keterangan']; ?></td></tr>
                        </table>
                        <a href="peminjaman.php" class="btn btn-secondary">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    <?php include 'partials/footer.php';
?>
