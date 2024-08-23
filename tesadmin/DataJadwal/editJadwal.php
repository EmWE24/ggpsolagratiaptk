<?php
  include '../koneksi.php';
  $kode = $_GET['id'];
  
  if (isset($_POST['simpan'])){
    $_FILES['poster']['name'] = $kode . '.jpg';
    $poster = $_FILES['poster']['name'];
    $cek = move_uploaded_file($_FILES['poster']['tmp_name'], '../../img/jadwal/' . $poster .'/');
    
    $nama = $_POST['nama'];
    $tanggal = $_POST['tanggal'];
    $waktu = $_POST['waktu'];
    $tipe = $_POST['tipe'];
    $link = $_POST['link'];

    $update = mysqli_query($conn, "UPDATE TBL_JADWAL SET poster = '$poster', nama_jadwal = '$nama', tanggal = '$tanggal', waktu = '$waktu', tipe_jadwal = '$tipe', link = '$link' WHERE kd_jadwal = '$kode'");
    
    echo "<script>
            alert('data berhasil diedit!');
            document.location.href = 'DataJadwal.php';
          </script> ";
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Edit Data Jadwal</title>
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
  <?php
      $hasil = mysqli_query($conn, "SELECT * FROM TBL_JADWAL WHERE kd_jadwal = '$kode'");
      $baris = mysqli_fetch_array($hasil);
    ?>
  <form method="post" action="" enctype="multipart/form-data">
      <div class="formDaftar">
        <h1>Edit Data</h1>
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
            <input type="text" name="nama" placeholder="Masukkan nama jadwal" value="<?= $baris['nama_jadwal'] ?>" required />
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
                value="<?= $baris['tanggal'] ?>"
                required
              />
            </div>
            <div class="textBox">
              <div class="details">
                <p>Waktu</p>
                <span>Wajib diisi</span>
              </div>
              <input type="time" name="waktu" placeholder="Masukkan waktu" value="<?= $baris['waktu'] ?>" required />
            </div>
          </div>
          <div class="cboBox">
            <div class="details">
                <p>Tipe Jadwal</p>
                <span>Wajib dipilih</span>
            </div>
            <select name="tipe" id="tipe">
            <option value="none">--Pilih Jadwal--</option>
              <option value="umum" <?php if($baris['tipe_jadwal'] == "umum") { echo "selected"; } ?> >Umum</option>
              <option value="online" <?php if($baris['tipe_jadwal'] == "online") { echo "selected"; } ?> >Online</option>
              <option value="katekisasi" <?php if($baris['tipe_jadwal'] == "katekisasi") { echo "selected"; } ?> >Katekisasi</option>
            </select>
          </div>
          <div class="textBox">
            <div class="details">
              <p>Link</p>
              <span>Wajib diisi</span>
            </div>
            <input type="text" name="link" placeholder="Masukkan link" value="<?= $baris['link'] ?>" required />
          </div>
        <div class="button-container">
          <input type="submit" name="simpan" id="simpan" value="Simpan" />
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
