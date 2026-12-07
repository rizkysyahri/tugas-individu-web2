<?php include 'partials/header.php';

include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_aset = $_POST['kode_aset'];
    $nama_aset = $_POST['nama_aset'];
    $kategori = $_POST['kategori'];
    $nama_peminjam = $_POST['nama_peminjam'];
    $tanggal_pinjam = $_POST['tanggal_pinjam'];
    $tanggal_kembali = $_POST['tanggal_kembali'] !== '' ? "'" . $_POST['tanggal_kembali'] . "'" : 'NULL';
    $status = $_POST['status'];
    $keterangan = $_POST['keterangan'];

    $foto = null;
    if (!empty($_FILES['foto']['name'])) {
        $namaFile = $_FILES['foto']['name'];
        $temp = $_FILES['foto']['tmp_name'];
        $folder = "uploads/";

        if (!file_exists($folder)) {
            mkdir($folder, 0777, true);
        }

        $fotoname = $folder . basename($namaFile);
        if (move_uploaded_file($temp, $fotoname)) {
            $foto = $namaFile;
        }
    }

    $query = "INSERT INTO tb_peminjaman (kode_aset, nama_aset, kategori, nama_peminjam, tanggal_pinjam, tanggal_kembali, status, foto, keterangan)
              VALUES ('$kode_aset', '$nama_aset', '$kategori', '$nama_peminjam', '$tanggal_pinjam', $tanggal_kembali, '$status', " . ($foto ? "'$foto'" : 'NULL') . ", '$keterangan')";
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data berhasil ditambahkan!'); window.location.href='peminjaman.php';</script>";
    } else {
        echo "<script>alert('Terjadi kesalahan: " . mysqli_error($koneksi) . "'); window.location.href='tambah.php';</script>";
    }
}

?>
    <div class="main-content ">
        <div class="container-fluid mt-5">
            <div class="row">
                <div class="col-lg-12">
                    <header class="py-2">
                        <h3>Tambah Peminjaman Inventaris Kampus</h3>
                    </header>
                    <form action="" method="POST" enctype="multipart/form-data" id="myForm">
                        <div class="py-3 row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="kode_aset" class="form-label">Kode Aset</label>
                                    <input type="text" class="form-control" id="kode_aset" name="kode_aset" required>
                                </div>
                                <div class="form-group">
                                    <label for="nama_aset" class="form-label">Nama Aset</label>
                                    <input type="text" class="form-control" id="nama_aset" name="nama_aset" required>
                                </div>
                                <div class="form-group">
                                    <label for="kategori" class="form-label">Kategori</label>
                                    <select class="form-control" id="kategori" name="kategori" required>
                                        <option value="">Pilih Kategori</option>
                                        <?php
                                            $kategoriResult = mysqli_query($koneksi, "SELECT * FROM tb_kategori");
                                            while ($kat = mysqli_fetch_assoc($kategoriResult)) {
                                                echo "<option value='".$kat['nama_kategori']."'>".$kat['nama_kategori']."</option>";
                                            }
                                        ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="nama_peminjam" class="form-label">Nama Peminjam</label>
                                    <input type="text" class="form-control" id="nama_peminjam" name="nama_peminjam" required>
                                </div>
                                <div class="form-group">
                                    <label for="tanggal_pinjam" class="form-label">Tanggal Pinjam</label>
                                    <input type="date" class="form-control" id="tanggal_pinjam" name="tanggal_pinjam" required>
                                </div>
                                <div class="form-group">
                                    <label for="tanggal_kembali" class="form-label">Tanggal Kembali</label>
                                    <input type="date" class="form-control" id="tanggal_kembali" name="tanggal_kembali">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-control" id="status" name="status" required>
                                        <option value="Dipinjam">Dipinjam</option>
                                        <option value="Dikembalikan">Dikembalikan</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="keterangan" class="form-label">Keterangan</label>
                                    <textarea class="form-control" id="keterangan" name="keterangan" rows="4" cols="20"></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="foto" class="form-label">Foto Bukti (opsional)</label>
                                    <input type="file" class="form-control" id="foto" name="foto">
                                    <br>
                                    <img src="#" alt="Preview Foto" id="previewImg" style="max-width: 200px; max-height: 200px; display: none;">
                                </div>
                            </div>
                            <div class="col-12 pt-3">
                                <button type="submit" class="btn btn-primary">Simpan</button>
                                <a href="peminjaman.php" class="btn btn-secondary">Kembali</a>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('foto').addEventListener('change', function(event) {
            const [file] = event.target.files;
            if (file) {
                const previewImg = document.getElementById('previewImg');
                previewImg.src = URL.createObjectURL(file);
                previewImg.style.display = 'block';
            }
        });
    </script>
    <?php include 'partials/footer.php';
?>
