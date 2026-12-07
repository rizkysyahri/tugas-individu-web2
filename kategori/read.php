<?php
    include '../koneksi.php';

    $query = "SELECT * FROM tb_kategori";
    $result = mysqli_query($koneksi, $query);
    $no = 1;
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>".$no++."</td>
                <td>".$row['nama_kategori']."</td>
                <td>
                <button data-id='".$row['kategori_id']."' class='btn btn-danger btn-sm-deleteBtn'>Delete</button>
                </td>
            </tr>";
    }
?>
