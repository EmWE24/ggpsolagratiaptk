<?php
  include '../koneksi.php';
  $kode = $_GET['id'];

  if (isset($_POST['simpan'])) {
    $topik = $_POST['topik'];
    $tanggal = $_POST['tanggal'];
    $isi_ayat = $_POST['isiAyat'];
    $injil = $_POST['injil'];
    $pasal = $_POST['pasal'];
    $ayat_from = $_POST['ayat-1'];
    $ayat_to = $_POST['ayat-2'];
    $isi = $_POST['isi'];

    $update = mysqli_query($conn, "UPDATE TBL_RENUNGAN SET topik = '$topik', tanggal = '$tanggal', isi_ayat = '$isi_ayat',injil = '$injil'
              ,pasal = '$pasal',ayat_from = '$ayat_from',ayat_to = '$ayat_to',isi = '$isi' WHERE kd_renungan = '$kode'");
    
    if (mysqli_affected_rows($conn) > 0) {
      echo "
        <script>
          alert('data berhasil diupdate!');
          document.location.href = 'DataRenungan.php';
        </script>
      ";
    } else {
      echo "
        <script>
          alert('data gagal diupdate!');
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
    <title>Edit Data Renungan</title>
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
      $hasil = mysqli_query($conn, "SELECT * FROM TBL_RENUNGAN WHERE kd_renungan = '$kode'");
      $baris = mysqli_fetch_array($hasil);
    ?>
    <form method="post">
      <div class="formDaftar">
        <h1>Edit Data</h1>
        <div class="form">
          <div class="textBox">
            <div class="details">
              <p>Topik</p>
              <span>Wajib diisi</span>
            </div>
            <input type="text" name="topik" placeholder="Masukkan topik" value="<?= $baris['topik'] ?>" required />
          </div>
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
          <div class="textAreaBox">
            <div class="details">
              <p>Isi Ayat</p>
              <span>Wajib diisi</span>
            </div>
            <textarea
              name="isiAyat"
              id="isiAyat"
              placeholder="Masukkan isi ayat"
              required
            ><?= $baris['isi_ayat'] ?></textarea>
          </div>
          <div class="four-column">
          <div class="textBox">
            <div class="details">
              <p>Injil</p>
              <span>Wajib diisi</span>
            </div>
            <input type="text" name="injil" placeholder="Masukkan injil" value="<?= $baris['injil'] ?>" required />
          </div>
          <div class="textBox">
            <div class="details">
              <p>Pasal</p>
              <span>Wajib diisi</span>
            </div>
            <input type="text" name="pasal" placeholder="Masukkan pasal" value="<?= $baris['pasal'] ?>" required />
          </div>
          <div class="ayat">
            <div class="textBox">
              <div class="details">
                <p>Ayat</p>
                <span>Wajib diisi</span>
              </div>
              <input type="number" name="ayat-1" id="ayat-1" value="<?= $baris['ayat_from'] ?>" required />
            </div>
            <span>
              <div class="textBox">
                <p id="sampai" >-</p>
              </div>
            </span>
            <span>
              <div class="textBox">
                <input type="number" name="ayat-2" id="ayat-2" value="<?= $baris['ayat_to'] ?>" />
              </div>
            </span>
          </div>
          </div>
          <div class="textAreaBox">
            <div class="details">
              <p>Isi Renungan</p>
              <span>Wajib diisi</span>
            </div>
            <textarea
              name="isi"
              id="isi"
              placeholder="Masukkan isi renungan"
              required
            ><?= $baris['isi'] ?></textarea>
          </div>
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
