<?php
  include '../koneksi.php';
  $kode = $_GET['id'];

  if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $tempat_lahir = $_POST['tempatL'];
    $tanggal_lahir = $_POST['tanggalL'];
    $jenis_kelamin = $_POST['jk'];
    $nama_ayah = $_POST['namaAyah'];
    $nama_ibu = $_POST['namaIbu'];
    $alamat = $_POST['alamat'];
    $no_WA = $_POST['noWA'];
    $baptis = $_POST['baptis'];

    $update = mysqli_query($conn, "UPDATE TBL_JEMAAT SET nama = '$nama', tempat_lahir = '$tempat_lahir',tanggal_lahir = '$tanggal_lahir'
              ,jenis_kelamin = '$jenis_kelamin',nama_ayah = '$nama_ayah',nama_ibu = '$nama_ibu',alamat = '$alamat',no_wa = '$no_WA',baptis = '$baptis' WHERE kd_jemaat = '$kode'");
    
    if (mysqli_affected_rows($conn) > 0) {
      echo "
        <script>
          alert('data berhasil diupdate!');
          document.location.href = 'DataJemaat.php';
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
    <title>Edit Data Jemaat</title>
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
      $hasil = mysqli_query($conn, "SELECT * FROM TBL_JEMAAT WHERE kd_jemaat = '$kode'");
      $baris = mysqli_fetch_array($hasil);
    ?>
    <form method="post">
      <div class="formDaftar">
        <h1>Edit Data</h1>
        <div class="form">
          <div class="textBox">
            <div class="details">
              <p>Nama</p>
              <span>Wajib diisi</span>
            </div>
            <input type="text" name="nama" placeholder="Masukkan nama" value="<?= $baris['nama'] ?>" required />
          </div>
          <div class="two-column">
            <div class="textBox">
              <div class="details">
                <p>Tempat Lahir</p>
                <span>Wajib diisi</span>
              </div>
              <input type="text" name="tempatL" placeholder="Masukkan tempat lahir" value="<?= $baris['tempat_lahir'] ?>" required />
            </div>
            <div class="textBox">
              <div class="details">
                <p>Tanggal Lahir</p>
                <span>Wajib diisi</span>
              </div>
              <input
                type="date"
                name="tanggalL"
                id="tanggalL"
                placeholder="Masukkan tanggal lahir"
                value="<?= $baris['tanggal_lahir'] ?>"
                required
              />
            </div>
          </div>
          <div class="textBox">
            <div class="details">
              <p>Nama Ayah</p>
              <span>Wajib diisi</span>
            </div>
            <input type="text" name="namaAyah" placeholder="Masukkan nama ayah" value="<?= $baris['nama_ayah'] ?>" required />
          </div>
          <div class="textBox">
            <div class="details">
              <p>nama ibu</p>
              <span>Wajib diisi</span>
            </div>
            <input type="text" name="namaIbu" placeholder="Masukkan nama ibu" value="<?= $baris['nama_ibu'] ?>" required />
          </div>
          <div class="two-column">
            <div class="rdbBox">
              <div class="details">
                <p>Jenis Kelamin</p>
                <span>Wajib diisi</span>
              </div>
              <div class="rdb-container">
                <div class="rdb">
                  <input
                    type="radio"
                    name="jk"
                    id="laki-laki"
                    value="Laki-Laki"
                    <?php if($baris['jenis_kelamin'] == "Laki-Laki") 
                    echo "checked";
                    ?>
                    required="required"
                  />
                  <label for="laki-laki">Laki-Laki</label>
                </div>
                <div class="rdb">
                  <input
                    type="radio"
                    name="jk"
                    id="perempuan"
                    value="Perempuan"
                    <?php if($baris['jenis_kelamin'] == "Perempuan") 
                    echo "checked";
                    ?>
                    required="required"
                  />
                  <label for="perempuan">Perempuan</label>
                </div>
              </div>
            </div>
            <div class="rdbBox">
              <div class="details">
                <p>Telah diBaptis</p>
                <span>Wajib diisi</span>
              </div>
              <div class="rdb-container">
                <div class="rdb">
                  <input type="radio" name="baptis" id="sudah" value="Sudah" <?php if($baris['baptis'] == "Sudah") 
                    echo "checked";
                    ?> required="required"/>
                  <label for="sudah">Sudah</label>
                </div>
                <div class="rdb">
                  <input type="radio" name="baptis" id="belum" value="Belum" <?php if($baris['baptis'] == "Belum") 
                    echo "checked";
                    ?> required="required"/>
                  <label for="belum">Belum</label>
                </div>
              </div>
            </div>
          </div>
          <div class="textAreaBox">
            <div class="details">
              <p>Alamat</p>
              <span>Wajib diisi</span>
            </div>
            <textarea
              name="alamat"
              id="alamat"
              placeholder="Masukkan alamat"
              required
            ><?= $baris['alamat'] ?></textarea>
          </div>
          <div class="textBox">
            <div class="details">
              <p>Nomor Whatsapp</p>
              <span>Wajib diisi</span>
            </div>
            <input
              type="text"
              name="noWA"
              placeholder="Masukkan nomor whatsapp aktif"
              value="<?= $baris['no_wa'] ?>"
              required
            />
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
