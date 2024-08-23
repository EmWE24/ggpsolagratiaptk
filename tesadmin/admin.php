<?php
  include 'koneksi.php';

  $kode = $_GET['id'];
  $hasil = mysqli_query($conn, "SELECT * FROM TBL_MAJELIS WHERE kd_majelis = '$kode'");
  $baris = mysqli_fetch_array($hasil);
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin</title>

    <!-- Icons -->
    <script src="https://unpkg.com/feather-icons"></script>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
      rel="stylesheet"
    />

    <!-- My CSS -->
    <link rel="stylesheet" href="styleAdmin.css?v=<?php echo time(); ?>" />
  </head>
  <body>
    <!-- sidebar start -->
    <div class="sidebar extend">
      <div class="menu-btn">
      <a href="#" >
        <i data-feather="menu" id="menu"></i>
      </a>
      </div>
      <div class="sidebar-head">
        <div class="profile">
          <img src="../img/profile/<?= $baris['profile'] ?>" onerror = 'this.src = "../img/profileNotFound.png"'/>
        </div>
        <div class="nama">
          <p><?= $baris['nama'] ?></p>
        </div>
      </div>
      <div class="sidebar-body">
        <ul class="menu">
          <li>
            <a
              href="#"
              onclick="changeIFrame('DataRenungan/DataRenungan.php')"
              class="btns active"
              ><i data-feather="book" class="icon-menu"></i><span class="desc">Renungan</span></a>
          </li>
          <li>
            <a
              href="#"
              onclick="changeIFrame('DataJadwal/DataJadwal.php')"
              class="btns"
              ><i data-feather="clock" class="icon-menu"></i><span class="desc">Jadwal</span></a>
          </li>
          <li>
            <a
              href="#"
              onclick="changeIFrame('DataMajelis/DataMajelis.php')"
              class="btns"
              ><i data-feather="users" class="icon-menu"></i><span class="desc">Majelis</span></a>
          </li>
          <li>
            <a href="#" onclick="changeIFrame('DataJemaat/DataJemaat.php')" class="btns"
              ><i data-feather="list" class="icon-menu"></i><span class="desc">Jemaat</span></a>
          </li>
          <li>
            <a href="#" onclick="changeIFrame('DataBaptis/DataBaptis.php')" class="btns"
              ><i data-feather="list" class="icon-menu"></i><span class="desc">Baptis</span></a>
          </li>
          <li>
            <a href="#" onclick="changeIFrame('laporan.html')" class="btns"
              ><i data-feather="book" class="icon-menu"></i><span class="desc">Laporan</span></a>
          </li>
          <li>
            <a href="#" onclick="changeIFrame('../home.php')" class="btns"
              ><i data-feather="globe" class="icon-menu"></i><span class="desc">Website</span></a>
          </li>
          <li>
            <a href="#" onclick="location.href = '../login.html'" class="btns"
              ><i data-feather="log-out" class="icon-menu"></i><span class="desc">Log Out</span></a>
          </li>
        </ul>
      </div>
    </div>
    <!-- sidebar end -->

    <!-- Content start -->
    <div class="iframe-container">
      <iframe src="DataRenungan/DataRenungan.php" id="iframe-content"></iframe>
    </div>
    <!-- Content end -->

    <!-- Icons -->
    <script>
      feather.replace();
    </script>

    <!-- My JS -->
    <script src="../js/scriptAdmin.js"></script>
  </body>
</html>
