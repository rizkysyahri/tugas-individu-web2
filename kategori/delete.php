<?php
include '../koneksi.php';

$kategori_id = $_GET['kategori_id'];

$query = "DELETE FROM tb_kategori WHERE kategori_id = $kategori_id";
if (mysqli_query($koneksi, $query)) {
    echo "Data berhasil dihapus";
} else {
    echo "error: " . $query . "<br>" . mysqli_error($koneksi);
}
?>
