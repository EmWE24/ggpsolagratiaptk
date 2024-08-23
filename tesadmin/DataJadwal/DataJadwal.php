<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Data Jadwal</title>

    <!-- CSS -->
    <link rel="stylesheet" href="../styleTabel.css?v=<?php echo time(); ?>" />

    <!-- Boostrap Table CSS -->
    <link rel="stylesheet" href="../datatables/datatables.css" />
  </head>
  <body>
    <div class="nav">
      <a href="tambahJadwal.php" class="add-btn" style="width: 128px"
        >Tambah</a
      >
    </div>
    <table id="datatables" class="cell-border hover">
      <thead>
        <tr>
          <th>Kode Jadwal</th>
          <th>Poster</th>
          <th>Nama Jadwal</th>
          <th>Tanggal</th>
          <th>Waktu</th>
          <th>Tipe Jadwal</th>
          <th>Link</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        include '../koneksi.php';

        $hasil = mysqli_query($conn, 'SELECT * FROM TBL_JADWAL ORDER BY kd_jadwal DESC');
        while($baris = mysqli_fetch_array($hasil)) :
        echo "
        <tr>
          <td>" . $baris['kd_jadwal'] . "</td>
          <td><img width='80px' src='../../img/jadwal/" . $baris['poster'] . "'></td>
          <td>" . $baris['nama_jadwal'] . "</td>
          <td>" . $baris['tanggal'] . "</td>
          <td>" . $baris['waktu'] . "</td>
          <td>" . $baris['tipe_jadwal'] . "</td>
          <td>" . $baris['link'] . "</td>
          <td id='aksi'>
            <a
              href='hapusJadwal.php ? id=" . $baris['kd_jadwal'] . "'
              class='delete-btn'
              ><i data-feather='trash-2'></i>Hapus</a
            >
            <a
              href='editJadwal.php ? id=" . $baris['kd_jadwal'] . "'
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
