<?php
include '../koneksi.php';

$user_id = $_GET['user_id'];

$query = "DELETE FROM tb_user WHERE user_id = $user_id";
if (mysqli_query($koneksi, $query)) {
    echo "Data berhasil dihapus";
} else {
    echo "error: " . $query . "<br>" . mysqli_error($koneksi);
}
?>
