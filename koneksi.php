<?php
$koneksi = mysqli_connect('db', 'root', 'root', 'peminjaman_aset');
if (!$koneksi) {
    die('Koneksi gagal: ' . mysqli_connect_error());
}
