<?php include 'partials/header.php';

include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $query = "SELECT * FROM tb_peminjaman WHERE id=$id";
    $result = mysqli_query($koneksi, $query);
    $data = mysqli_fetch_assoc($result);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_aset = $_POST['kode_aset'];
    $nama_aset = $_POST['nama_aset'];
    $kategori = $_POST['kategori'];
    $nama_peminjam = $_POST['nama_peminjam'];
    $tanggal_pinjam = $_POST['tanggal_pinjam'];
    $tanggal_kembali = $_POST['tanggal_kembali'] !== '' ? "'" . $_POST['tanggal_kembali'] . "'" : 'NULL';
    $status = $_POST['status'];
    $keterangan = $_POST['keterangan'];

    $query = "UPDATE tb_peminjaman SET kode_aset='$kode_aset', nama_aset='$nama_aset', kategori='$kategori', nama_peminjam='$nama_peminjam', tanggal_pinjam='$tanggal_pinjam', tanggal_kembali=$tanggal_kembali, status='$status', keterangan='$keterangan' WHERE id=$id";
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location.href='peminjaman.php';</script>";
    } else {
        echo "<script>alert('Terjadi kesalahan: " . mysqli_error($koneksi) . "'); window.location.href='peminjaman.php';</script>";
    }
}

?>
    <div class="main-content ">
        <div class="container-fluid mt-5">
            <div class="row">
                <div class="col-lg-12">
                    <header class="py-2">
                        <h3>Edit Peminjaman Inventaris Kampus</h3>
                    </header>
                    <form action="" method="POST" id="myForm">
                        <div class="py-3 row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="kode_aset" class="form-label">Kode Aset</label>
                                    <input type="text" class="form-control" id="kode_aset" name="kode_aset" value="<?= $data['kode_aset'] ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="nama_aset" class="form-label">Nama Aset</label>
                                    <input type="text" class="form-control" id="nama_aset" name="nama_aset" value="<?= $data['nama_aset'] ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="kategori" class="form-label">Kategori</label>
                                    <select class="form-control" id="kategori" name="kategori" required>
                                        <?php
                                            $kategoriResult = mysqli_query($koneksi, "SELECT * FROM tb_kategori");
                                            while ($kat = mysqli_fetch_assoc($kategoriResult)) {
                                                $selected = ($data['kategori'] === $kat['nama_kategori']) ? 'selected' : '';
                                                echo "<option value='".$kat['nama_kategori']."' $selected>".$kat['nama_kategori']."</option>";
                                            }
                                        ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="nama_peminjam" class="form-label">Nama Peminjam</label>
                                    <input type="text" class="form-control" id="nama_peminjam" name="nama_peminjam" value="<?= $data['nama_peminjam'] ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="tanggal_pinjam" class="form-label">Tanggal Pinjam</label>
                                    <input type="date" class="form-control" id="tanggal_pinjam" name="tanggal_pinjam" value="<?= $data['tanggal_pinjam'] ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="tanggal_kembali" class="form-label">Tanggal Kembali</label>
                                    <input type="date" class="form-control" id="tanggal_kembali" name="tanggal_kembali" value="<?= $data['tanggal_kembali'] ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-control" id="status" name="status" required>
                                        <option value="Dipinjam" <?= ($data['status'] === 'Dipinjam') ? 'selected' : '' ?>>Dipinjam</option>
                                        <option value="Dikembalikan" <?= ($data['status'] === 'Dikembalikan') ? 'selected' : '' ?>>Dikembalikan</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="keterangan" class="form-label">Keterangan</label>
                                    <textarea class="form-control" id="keterangan" name="keterangan" rows="4" cols="20"><?= $data['keterangan'] ?></textarea>
                                </div>
                            </div>
                            <div class="col-12 pt-3">
                                <button type="submit" class="btn btn-primary">Ubah</button>
                                <a href="peminjaman.php" class="btn btn-secondary">Kembali</a>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
    <?php include 'partials/footer.php';
?>
