<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Data Renungan</title>

    <!-- CSS -->
    <link rel="stylesheet" href="../styleTabel.css?v=<?php echo time(); ?>" />

    <!-- Boostrap Table CSS -->
    <link rel="stylesheet" href="../datatables/datatables.css" />
  </head>
  <body>
    <div class="nav">
      <a href="tambahRenungan.php" class="add-btn" style="width: 128px"
        >Tambah</a
      >
    </div>
    <table id="datatables" class="cell-border hover">
      <thead>
        <tr>
          <th>Kode Renungan</th>
          <th>Topik</th>
          <th>Tanggal</th>
          <th>Isi Ayat</th>
          <th>Injil</th>
          <th>Pasal</th>
          <th>Ayat From</th>
          <th>Ayat To</th>
          <th>Isi</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        include '../koneksi.php';

        $hasil = mysqli_query($conn, 'SELECT * FROM TBL_RENUNGAN');
        while($baris = mysqli_fetch_array($hasil)) :
        echo "
        <tr>
          <td>" . $baris['kd_renungan'] . "</td>
          <td>" . $baris['topik'] . "</td>
          <td>" . $baris['tanggal'] . "</td>
          <td><div>" . $baris['isi_ayat'] . "</div></td>
          <td>" . $baris['injil'] . "</td>
          <td>" . $baris['pasal'] . "</td>
          <td>" . $baris['ayat_from'] . "</td>
          <td>" . $baris['ayat_to'] . "</td>
          <td><div>" . $baris['isi'] . "</div></td>
          <td id='aksi'>
            <a
              href='hapusRenungan.php ? id=" . $baris['kd_renungan'] . "'
              class='delete-btn'
              ><i data-feather='trash-2'></i>Hapus</a
            >
            <a
              href='editRenungan.php ? id=" . $baris['kd_renungan'] . "'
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
