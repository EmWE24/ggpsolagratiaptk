<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Data Majelis</title>

    <!-- CSS -->
    <link rel="stylesheet" href="../styleTabel.css?v=<?php echo time(); ?>" />

    <!-- Boostrap Table CSS -->
    <link rel="stylesheet" href="../datatables/datatables.css" />
  </head>
  <body>
    <div class="nav">
      <a href="tambahMajelis.php" class="add-btn" style="width: 128px"
        >Tambah</a
      >
    </div>
    <table id="datatables" class="cell-border hover">
      <thead>
        <tr>
          <th>Kode Majelis</th>
          <th>Profile</th>
          <th>Nama</th>
          <th>Alamat</th>
          <th>Tempat Lahir</th>
          <th>Tanggal Lahir</th>
          <th>Jenis Kelamin</th>
          <th>Nomor WA</th>
          <th>Majelis</th>
          <th>Instagram</th>
          <th>Youtube</th>
          <th>Tiktok</th>
          <th>Baptis</th>
          <th>Keterangan</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        include '../koneksi.php';

        $hasil = mysqli_query($conn, 'SELECT * FROM TBL_MAJELIS ORDER BY kd_majelis DESC');
        while($baris = mysqli_fetch_array($hasil)) :
        echo "
        <tr>
          <td>" . $baris['kd_majelis'] . "</td>
          <td><img width='80px' src='../../img/profile/" . $baris['profile'] . "'></td>
          <td>" . $baris['nama'] . "</td>
          <td>" . $baris['alamat'] . "</td>
          <td>" . $baris['tempat_lahir'] . "</td>
          <td>" . $baris['tanggal_lahir'] . "</td>
          <td>" . $baris['jenis_kelamin'] . "</td>
          <td>" . $baris['no_wa'] . "</td>
          <td>" . $baris['majelis'] . "</td>
          <td>" . $baris['instagram'] . "</td>
          <td>" . $baris['youtube'] . "</td>
          <td>" . $baris['tiktok'] . "</td>
          <td>" . $baris['baptis'] . "</td>
          <td><div>" . $baris['keterangan'] . "</div></td>
          <td id='aksi'>
            <a
              href='hapusMajelis.php ? id=" . $baris['kd_majelis'] . "'
              class='delete-btn'
              ><i data-feather='trash-2'></i>Hapus</a
            >
            <a
              href='editMajelis.php ? id=" . $baris['kd_majelis'] . "'
              class='edit-btn'
              >Edit</a
            >
          </td>
        </tr> ";
        endwhile; ?>
      </tbody>
    </table>

    <!-- JavaScript -->
    <script src="../datatables/datatables.js"></script>
    <script type="text/javascript">
      new DataTable('#datatables');
    </script>
  </body>
</html>
