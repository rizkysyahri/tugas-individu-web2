<?php
    require_once 'dompdf/autoload.inc.php';
    include 'koneksi.php';

    use Dompdf\Dompdf;
    use Dompdf\Options;

    $options = new Options();
    $options->set('isRemotedEnable', true);
    $options->set('chroot', __DIR__);

    $dompdf = new Dompdf($options);

    ob_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Data Peminjaman Inventaris Kampus</title>

    <style>
        body {
            font-family: Arial, Helvetica ,sans-serif;
            font-size: 11px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }

        .header h2 {
            margin: 0;
            font-size: 18px;
            text-transform: uppercase;
        }
        .header p {
            margin: 5px 0 0 0;
            font-size: 11px;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            border: 1px solid #444;
            padding: 6px 8px;
            text-align: center;
            vertical-align: middle
        }

        th {
            background-color: cyan;
            font-weight: bold;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Data Peminjaman Inventaris Kampus</h2>
        <p>Dicetak pada  : <?= date('d-m-Y H:i') ?></p>
    </div>
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="10%">Kode Aset</th>
                <th width="20%">Nama Aset</th>
                <th width="20%">Peminjam</th>
                <th width="12%">Tgl Pinjam</th>
                <th width="12%">Tgl Kembali</th>
                <th width="11%">Status</th>
                <th width="10%">Keterangan</th>
            </tr>
        </thead>
        <tbody>
                            <?php
                                $query = "SELECT * FROM tb_peminjaman ORDER BY id";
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
                                    <td>".$row['keterangan']."</td>
                                    </tr>";
                                }
                            ?>
                        </tbody>
    </table>
</body>
</html>
<?php
    $html = ob_get_clean();
    $dompdf->loadhtml($html);
    $dompdf->setPaper('A4', 'landscape');
    $dompdf->render();
    $dompdf->stream('Data_Peminjaman_Aset.pdf', array("Attachment" => false));
?>
