<?php
    include 'koneksi.php';

    $data = $_GET['data'];

    if ($data == 'tbl_jemaat') {
        $nama = 'Jemaat';
    }else{
        $nama = 'Baptis';
    }

    $kolom = $_GET['kolom'];
    $awal = $_GET['awal'];
    $akhir = $_GET['akhir'];

    $awal1 = date_format(date_create($awal), 'd-m-Y');
    $akhir1 = date_format(date_create($akhir), 'd-m-Y');

    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=Laporan_".$nama."_".$awal1."_".$akhir1.".xls"); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <style type="text/css">
        table,th,td{
            border: 1px solid black;
        }

        table th {
            height: 35px;
            padding: 0px 30px;
        }

        p{
            text-align: center;
            font-size: 14px;
            font-weight: bold;
        }
    </style>
    <table>
      <thead>
    <?php
        if ($data == 'tbl_daftarbaptis') {
            echo "<p>LAPORAN BAPTIS GGP SOLA GRATIA PONTIANAK<br>TANGGAL ".$awal1." s/d ".$akhir1."</p>";

            echo "<tr>
            <th>Nomor</th>
            <th>No Baptis</th>
            <th>Tanggal Daftar</th>
            <th>Tanggal Dibaptis</th>
            <th>Nama Pembaptis</th>
            <th>Nama</th>
            <th>Tempat Lahir</th>
            <th>Tanggal Lahir</th>
            <th>Nomor WA</th>
            <th>Alamat</th>
            <th>Nama Ayah</th>
            <th>Nama Ibu</th>
            <th>Asal Gereja</th>
            <th>Dizinkan</th>
            </tr>";
        } else {
            echo "<p>LAPORAN JEMAAT GGP SOLA GRATIA PONTIANAK<br>TANGGAL ".$awal1." s/d ".$akhir1."</p>";

            echo "<tr>
            <th>Kode Jemaat</th>
            <th>Nama</th>
            <th>Tempat Lahir</th>
            <th>Tanggal Lahir</th>
            <th>Jenis Kelamin</th>
            <th>Nama Ayah</th>
            <th>Nama Ibu</th>
            <th>Alamat</th>
            <th>Nomor WA</th>
            <th>Baptis</th>
            </tr>";
        }
    ?>
      </thead>
      <tbody>
        
    <?php
        $hasil = mysqli_query($conn, "SELECT * FROM $data WHERE $kolom BETWEEN '$awal' AND '$akhir'");
        while($baris = mysqli_fetch_array($hasil)) :
        if ($data == 'tbl_daftarbaptis') {
            echo "
            <tr>
            <td>" . $baris['nomor'] . "</td>
            <td>" . $baris['no_baptis'] . "</td>
            <td>" . $baris['tgl_daftar'] . "</td>
            <td>" . $baris['tgl_dibaptis'] . "</td>
            <td>" . $baris['nama_pembaptis'] . "</td>
            <td>" . $baris['nama'] . "</td>
            <td>" . $baris['tempat_lahir'] . "</td>
            <td>" . $baris['tgl_lahir'] . "</td>
            <td>" . $baris['no_wa'] . "</td>
            <td>" . $baris['alamat'] . "</td>
            <td>" . $baris['nama_ayah'] . "</td>
            <td>" . $baris['nama_ibu'] . "</td>
            <td>" . $baris['asal_gereja'] . "</td>
            <td>" . $baris['diizinkan'] . "</td>
            </tr> ";
        } else {
            echo "
            <tr>
            <td>" . $baris['kd_jemaat'] . "</td>
            <td>" . $baris['nama'] . "</td>
            <td>" . $baris['tempat_lahir'] . "</td>
            <td>" . $baris['tanggal_lahir'] . "</td>
            <td>" . $baris['jenis_kelamin'] . "</td>
            <td>" . $baris['nama_ayah'] . "</td>
            <td>" . $baris['nama_ibu'] . "</td>
            <td>" . $baris['alamat'] . "</td>
            <td>" . $baris['no_wa'] . "</td>
            <td>" . $baris['baptis'] . "</td>
            </tr> ";
        }
    endwhile; ?>
      </tbody>
    </table>
</body>
</html>