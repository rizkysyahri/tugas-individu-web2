<?php
include '../koneksi.php';

$query = "INSERT INTO tb_user (username, password) VALUES ('".$_POST['username']."', '".$_POST['password']."')";
if (mysqli_query($koneksi, $query)) {
    echo "Data berhasil disimpan";
} else {
    echo "Error: " . $query . "<br>" . mysqli_error($koneksi);
}
?>
