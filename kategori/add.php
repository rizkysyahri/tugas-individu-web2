<?php
include '../koneksi.php';

$query = "INSERT INTO tb_kategori (nama_kategori) VALUES ('".$_POST['nama_kategori']."')";
if (mysqli_query($koneksi, $query)) {
    echo "Data berhasil disimpan";
} else {
    echo "Error: " . $query . "<br>" . mysqli_error($koneksi);
}
?>
