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
          <li><a href="home.php #renungan" class="nav renungan select">Renungan</a></li>
          <li><a href="home.php #jadwal" class="nav jadwal">Jadwal</a></li>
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
        <h1>Renungan Harian</h1>
        <p>Temukan inspirasi setiap hari melalui kutipan dan refleksi mendalam kami. 
          Mulailah hari dengan pikiran positif dan hati yang tenang. 
          Dapatkan panduan dan semangat untuk menjalani hidup dengan lebih bermakna.</p>
      </div>
    </div>
    <!-- Header end -->

    <!-- Renungan start -->
    <div class="renungan">
      <div class="filter">
        <div class="bulan">
          <b
            ><i><p>Filter&nbsp;&nbsp;by&nbsp;&nbsp;:</p></i></b
          >
          <p>Bulan</p>
          <?php
            $hasil1 = mysqli_query($conn, 'SELECT * FROM tbl_renungan ORDER BY tanggal desc');
            $bln = 0;
            if(isset($_POST['bulan'])){
              $bln = $_POST['bulan'];
              if($bln == 00){
                $hasil1 = mysqli_query($conn, 'SELECT * FROM tbl_renungan ORDER BY tanggal desc');
              } else {
                $tahun = date('Y');
                $hasil1 = mysqli_query($conn, "SELECT * FROM gppsolagratiaptk.tbl_renungan where year(tanggal) = '$tahun' and month(tanggal) = '$bln'");
              }
            }
          ?>
          <form id="form" method="post">
            <select name="bulan" id="bulan" onchange="submit()">
              <option value="0" <?php if ($bln == 0) echo'selected="selected"'; ?>>Semua</option>
              <option value="1" <?php if ($bln == 1) echo'selected="selected"'; ?>>Januari</option>
              <option value="2" <?php if ($bln == 2) echo'selected="selected"'; ?>>Februari</option>
              <option value="3" <?php if ($bln == 3) echo'selected="selected"'; ?>>Maret</option>
              <option value="4" <?php if ($bln == 4) echo'selected="selected"'; ?>>April</option>
              <option value="5" <?php if ($bln == 5) echo'selected="selected"'; ?>>Mei</option>
              <option value="6" <?php if ($bln == 6) echo'selected="selected"'; ?>>Juni</option>
              <option value="7" <?php if ($bln == 7) echo'selected="selected"'; ?>>Juli</option>
              <option value="8" <?php if ($bln == 8) echo'selected="selected"'; ?>>Agustus</option>
              <option value="9" <?php if ($bln == 9) echo'selected="selected"'; ?>>September</option>
              <option value="10" <?php if ($bln == 10) echo'selected="selected"'; ?>>Oktober</option>
              <option value="11" <?php if ($bln == 11) echo'selected="selected"'; ?>>November</option>
              <option value="12" <?php if ($bln == 12) echo'selected="selected"'; ?>>Desember</option>
            </select>
          </form>
        </div>
      </div>
      <form method="post">
      <div class="renungan-seluruh">
        <?php
          while($baris1 = mysqli_fetch_array($hasil1)) :
          $tgl1 = date_create($baris1['tanggal']);
        ?>
        <div class="renungan-box">
          <h2><?= $baris1['topik'] ?></h2>
          <p>
            <i>
              <?= hari_ini(date_format($tgl1, 'D')) ?>,
              <?= date_format($tgl1, 'd-m-Y') ?>
            </i>
          </p>
          <div><p>" <?= $baris1['isi_ayat'] ?> "</div>
          </p>
          <p>
            <b><?= $baris1['injil'] ?> <?= $baris1['pasal'] ?> : <?= $baris1['ayat_from'] ?>-<?= $baris1['ayat_to'] ?></b>
          </p>
          <a style="cursor: pointer" href="renunganDetail.php ? id=<?= $baris1['kd_renungan'] ?>"
            >Lihat selengkapnya <i width="1.2rem" data-feather="arrow-right"></i
          ></a>
        </div>
        <?php endwhile; ?>
      </div>
      </form>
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
