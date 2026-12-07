<?php include 'partials/header.php';
?>
    <div class="main-content py-4">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 mt-2">
                    <header class="py-2">
                        <h3>Data Peminjaman Inventaris Kampus</h3>
                        <div class="text-end">
                            <a href="tambah.php" class="btn btn-primary">Tambah Peminjaman</a>
                            <a href="cetak_pdf.php" class="btn btn-success" target="_blank">Cetak PDF</a>
                        </div>
                    </header>
                    <table class="table table-bordered" id="tabel_peminjaman">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Aset</th>
                                <th>Nama Aset</th>
                                <th>Peminjam</th>
                                <th>Tgl Pinjam</th>
                                <th>Tgl Kembali</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                include 'koneksi.php';
                                $query = "SELECT * FROM tb_peminjaman ORDER BY id DESC";
                                $result = mysqli_query($koneksi, $query);
                                $no = 1;
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo "<tr>
                                    <td>".$no++."</td>
                                    <td>".$row['kode_aset']."</td>
                                    <td>".$row['nama_aset']."</td>
                                    <td>".$row['nama_peminjam']."</td>
                                    <td>".$row['tanggal_pinjam']."</td>
                                    <td>".($row['tanggal_kembali'] ?? '-')."</td>
                                    <td>".$row['status']."</td>
                                    <td>
                                    <a href='detail.php?id=" .$row['id']. "' class='btn btn-info'>Detail</a>
                                    <a href='edit.php?id=" .$row['id']. "' class='btn btn-warning'>Edit</a>
                                    <a href='hapus.php?id=" .$row['id']. "' class='btn btn-danger'>Delete</a>
                                    </td>
                                    </tr>";
                                }
                            ?>
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            $('#tabel_peminjaman').dataTable();
        })
    </script>
    <?php include 'partials/footer.php';
?>
