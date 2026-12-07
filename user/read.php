<?php
    include '../koneksi.php';

    $query = "SELECT * FROM tb_user";
    $result = mysqli_query($koneksi, $query);
    $no = 1;
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>".$no++."</td>
                <td>".$row['username']."</td>
                <td>".$row['password']."</td>
                <td>
                <button data-id='".$row['user_id']."' data-username='".$row['username']."' data-password='".$row['password']."' class='btn btn-warning btn-sm editBtn'>Edit</button>
                <button data-id='".$row['user_id']."' class='btn btn-danger btn-sm deleteBtn'>Delete</button>
                </td>
            </tr>";
    }
?>
