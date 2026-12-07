<?php
include '../koneksi.php';

$id = $_POST['userId'];
$username = $_POST['username'];
$password = $_POST['password'];

$query = "UPDATE tb_user SET username='$username', password='$password' WHERE user_id=$id";
if (mysqli_query($koneksi, $query)) {
    echo "Data berhasil diperbarui";
} else {
    echo "Error: " . $query . "<br>" . mysqli_error($koneksi);
}
?>
