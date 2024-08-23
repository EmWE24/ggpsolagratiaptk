<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Data Baptis</title>

    <!-- CSS -->
    <link rel="stylesheet" href="../styleTabel.css?v=<?php echo time(); ?>" />

    <!-- Boostrap Table CSS -->
    <link rel="stylesheet" href="../datatables/datatables.css" />
  </head>
  <body>
    <div class="nav">
      <a href="tambahBaptis.php" class="add-btn" style="width: 128px"
        >Tambah</a
      >
    </div>
    <table id="datatables" class="cell-border hover">
      <thead>
        <tr>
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
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        include '../koneksi.php';

        $hasil = mysqli_query($conn, 'SELECT * FROM TBL_DAFTARBAPTIS');
        while($baris = mysqli_fetch_array($hasil)) :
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
          <td id='aksi'>
            <a
              href='hapusBaptis.php ? id=" . $baris['nomor'] . "'
              class='delete-btn'
              ><i data-feather='trash-2'></i>Hapus</a
            >
            <a
              href='editBaptis.php ? id=" . $baris['nomor'] . "'
              class='edit-btn'
              >Edit</a
            >
            <a
              href='../../cetakBaptis.php ? id=" . $baris['nomor'] . "'
              class='cetak-btn'
              >Cetak</a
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
