<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Website Gereja</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,200;0,500;0,600;0,900;1,200;1,500;1,600;1,900&display=swap"
      rel="stylesheet"
    />

    <!-- My CSS -->
    <link rel="stylesheet" href="styleRenungan.css?v=<?php echo time(); ?>" />

    <!-- Icons -->
    <script src="https://unpkg.com/feather-icons"></script>
  </head>
  <body>
    <?php
      include 'koneksi.php'
    ?>
    <!-- Navbar start -->
    <div class="navbar transparent">
      <div class="logo">
        <img src="img/logo.png" />
        <a href="#home"
          ><p><span>GGP SOLA GRATIA</span> PONTIANAK</p>
        </a>
      </div>
      <div class="nav-navbar">
        <ul>
          <li><a href="home.php #home" class="nav home">Utama</a></li>
          <li><a href="home.php #about" class="nav about">Tentang</a></li>
          <li><a href="home.php #profile" class="nav profile">Profil</a></li>
          <li>
            <a href="home.php #renungan" class="nav renungan">Renungan</a>
          </li>
          <li>
            <a href="home.php #jadwal" class="nav jadwal select">Jadwal</a>
          </li>
          <li class="cbo">
            <a href="#daftar" class="nav daftar"
              >Daftar<i width="1.3rem" data-feather="chevron-down"></i
            ></a>
            <ul class="value">
              <li><a href="daftarJemaat.php" class="sub-nav">Jemaat</a></li>
              <li><a href="daftarBaptis.php" class="sub-nav">Baptis</a></li>
            </ul>
          </li>
        </ul>
      </div>
      <div class="extra-navbar">
        <i data-feather="menu" id="Menu"></i>
      </div>
    </div>
    <!-- Navbar end -->

    <!-- Header start -->
    <div class="header">
      <div class="content">
        <h1>Jadwal Katekisasi</h1>
        <p>Temukan jadwal katekisasi GGP Sola Gratia, tempat Anda dapat memperdalam iman Kristen dan hubungan spiritual. 
          Bergabunglah dengan kami untuk belajar dan tumbuh bersama dalam komunitas rohani yang mendalam.</p>
      </div>
    </div>
    <!-- Header end -->

    <!-- Renungan start -->
    <div class="katekisasi">
      <table>
        <thead>
          <th>Jadwal</th>
          <th>Tanggal</th>
          <th>Waktu</th>
        </thead>
        <tbody>
          <?php
            include 'koneksi.php';
            $hasil = mysqli_query($conn,'SELECT * FROM tbl_jadwal WHERE month(tanggal) > "'.date('m').'"-3 AND year(tanggal) = "'.date('Y').'" AND tipe_jadwal = "katekisasi" ORDER BY tanggal DESC');
            while($baris = mysqli_fetch_array($hasil)) :
            $tgl = date_create($baris['tanggal']);
            $wkt = date_create($baris['waktu']);
          ?>
          <tr>
            <td><?= $baris['nama_jadwal'] ?></td>
            <td><?= hari_ini(date_format($tgl, 'D')) ?>, <?= date_format($tgl, 'd-m-Y') ?></td>
            <td><?= date_format($wkt, 'H:i') ?> WIB</td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
    <!-- Renungan end -->

    <!-- Footer start -->
    <section class="footer" id="footer">
      <div class="footer-container">
        <div class="informasi">
          <div class="logo">
            <p><span>GGP SOLA GRATIA</span> PONTIANAK</p>
          </div>
          <div class="info">
            <div class="daftar">
              <p>DAFTAR</p>
              <a href="daftarJemaat.php">Jemaat</a>
              <a href="daftarBaptis.php">Baptis</a>
            </div>
            <div class="media">
              <p>MEDIA</p>
              <a href="https://www.facebook.com/Heros.Demokrasi.Dakhi77">FaceBook</a>
              <a href="https://www.instagram.com/ggpsolagratiaptk/">Instagram</a>
              <a href="http://www.youtube.com/@Pdt.Herosdemokrasidachi6773">YouTube</a>
              <a href="https://www.tiktok.com/@ggpsolagratiaptk">TikTok</a>
            </div>
            <div class="ibadah">
              <p>IBADAH</p>
              <a href="#jadwal">Jadwal</a>
              <a href="#renungan">Renungan</a>
            </div>
          </div>
        </div>
        <div class="hubungi">
          <!-- <div class="rekening">
            <p>Rekening Persembahan :</p>
            <h2>Nama<br /><span>BCA 0821892893</span></h2>
            <h2>Nama<br /><span>BCA 0821892893</span></h2>
          </div> -->
          <div class="Kontak">
            <p>Hubungi Kami :</p>
            <h2>Pdt. Heros Demokrasi Dakhi S.th<br /><span>08125705444</span></h2>
            <h2>pdm.Frin Meltin Harefa S.th<br /><span>081257040031</span></h2>
          </div>
          <div class="Kontak">
            <p></p>
            <h2>Sisilia<br /><span>089660530804</span></h2>
            <h2>Jimmy<br /><span>0895387523172</span></h2>
          </div>
        </div>
      </div>
      <div class="copyright">
        <p>Copyright@ggpsolagratiaptk</p>
      </div>
    </section>
    <!-- Footer end -->
    <!-- Icons JS -->
    <script>
      feather.replace();
    </script>

    <!-- My JS -->
    <script src="js/script2.js"></script>

    <?php
      function hari_ini($hari){            
        switch($hari){
          case 'Sun':
            $hari_ini = "Minggu";
          break;
       
          case 'Mon':			
            $hari_ini = "Senin";
          break;
       
          case 'Tue':
            $hari_ini = "Selasa";
          break;
       
          case 'Wed':
            $hari_ini = "Rabu";
          break;
       
          case 'Thu':
            $hari_ini = "Kamis";
          break;
       
          case 'Fri':
            $hari_ini = "Jumat";
          break;
       
          case 'Sat':
            $hari_ini = "Sabtu";
          break;
          
          default:
            $hari_ini = "Tidak di ketahui";		
          break;
        }
        return $hari_ini;
      }
    ?>
  </body>
</html>
