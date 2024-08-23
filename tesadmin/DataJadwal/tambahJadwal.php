<?php
  include '../koneksi.php';
  
  if (isset($_POST['tambah'])){
    $queryKode = mysqli_query($conn, 'SELECT right(max(kd_jadwal),3) as kode FROM tbl_jadwal');
    $hasil = mysqli_fetch_array($queryKode);
    $kd_jadwal = "JDW".substr("000", strlen((int)$hasil['kode'] + 1)).(int)$hasil['kode'] + 1;

    $_FILES['poster']['name'] = $kd_jadwal . '.jpg';
    $poster = $_FILES['poster']['name'];
    $cek = move_uploaded_file($_FILES['poster']['tmp_name'], '../../img/jadwal/' . $poster .'/');

    $nama = $_POST['nama'];
    $tanggal = $_POST['tanggal'];
    $waktu = $_POST['waktu'];
    $tipe = $_POST['tipe'];
    $link = $_POST['link'];

    $queryTambah = mysqli_query($conn, "INSERT INTO tbl_jadwal (kd_jadwal, poster, nama_jadwal, tanggal, waktu, tipe_jadwal, link) VALUES ('$kd_jadwal','$poster','$nama','$tanggal','$waktu','$tipe','$link')");
    
    if (mysqli_affected_rows($conn) > 0) {
      echo "
        <script>
          alert('data berhasil ditambahkan!');
          document.location.href = 'DataJadwal.php';
        </script>
      ";
    } else {
      echo "
        <script>
          alert('data gagal ditambahkan!');
        </script>
      ";
    }
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Tambah Data Majelis</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,200;0,500;0,600;0,900;1,200;1,500;1,600;1,900&display=swap"
      rel="stylesheet"
    />

    <!-- My CSS -->
    <link rel="stylesheet" href="../styleForm.css" />

    <!-- Icons -->
    <script src="https://unpkg.com/feather-icons"></script>
  </head>
  <body>
  <form method="post" action="" enctype="multipart/form-data">
      <div class="formDaftar">
        <h1>Input Data</h1>
        <div class="form">
          <div class="filebox">
            <div class="details">
              <p>Foto Poster</p>
              <span>(1080px * 1080px)</span>
            </div>
            <input type="file" name="poster" id="poster"/>
          </div>
          <div class="textBox">
            <div class="details">
              <p>Nama Jadwal</p>
              <span>Wajib diisi</span>
            </div>
            <input type="text" name="nama" placeholder="Masukkan nama jadwal" required />
          </div>
          <div class="two-column">
            <div class="textBox">
              <div class="details">
                <p>Tanggal</p>
                <span>Wajib diisi</span>
              </div>
              <input
                type="date"
                name="tanggal"
                id="tanggal"
                placeholder="Masukkan tanggal"
                required
              />
            </div>
            <div class="textBox">
              <div class="details">
                <p>Waktu</p>
                <span>Wajib diisi</span>
              </div>
              <input type="time" name="waktu" placeholder="Masukkan waktu" required />
            </div>
          </div>
          <div class="cboBox">
            <div class="details">
                <p>Tipe Jadwal</p>
                <span>Wajib dipilih</span>
            </div>
            <select name="tipe" id="tipe">
            <option value="none">--Pilih Jadwal--</option>
              <option value="umum">Umum</option>
              <option value="online">Online</option>
              <option value="katekisasi">Katekisasi</option>
            </select>
          </div>
          <div class="textBox">
            <div class="details">
              <p>Link</p>
              <span>Wajib diisi</span>
            </div>
            <input type="text" name="link" placeholder="Masukkan link" required />
          </div>
        <div class="button-container">
          <input type="submit" name="tambah" id="tambah" value="Tambah" />
          <input
            type="button"
            name="kembali"
            id="kembali"
            onclick="self.history.back();"
            value="Kembali"
          />
        </div>
      </div>
    </form>
    <!-- Icons JS -->
    <script>
      feather.replace();
    </script>

    <!-- My JS -->
    <script src="js/script2.js"></script>
  </body>
</html>