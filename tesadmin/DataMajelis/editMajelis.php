<?php
  include '../koneksi.php';
  $kode = $_GET['id'];
  
  if (isset($_POST['simpan'])){
    $_FILES['gambar']['name'] = $kode . '.jpg';
    $profile = $_FILES['gambar']['name'];
    $cek = move_uploaded_file($_FILES['gambar']['tmp_name'], '../../img/profile/' . $profile .'/');
    
    $nama = $_POST['nama'];
    $tempat_lahir = $_POST['tempatL'];
    $tanggal_lahir = $_POST['tanggalL'];
    $jenis_kelamin = $_POST['jk'];
    $baptis = $_POST['baptis'];
    $alamat = $_POST['alamat'];
    $keterangan = $_POST['keterangan'];
    $no_WA = $_POST['noWA'];
    $majelis = $_POST['majelis'];
    $ig = $_POST['ig'];
    $yt = $_POST['yt'];
    $tiktok = $_POST['tiktok'];

    $update = mysqli_query($conn, "UPDATE TBL_MAJELIS SET profile = '$profile', nama = '$nama', alamat = '$alamat', tempat_lahir = '$tempat_lahir', tanggal_lahir = '$tanggal_lahir', jenis_kelamin = '$jenis_kelamin', no_wa = '$no_WA', majelis = '$majelis', instagram = '$ig', youtube = '$yt', tiktok = '$tiktok', baptis = '$baptis', keterangan = '$keterangan' WHERE kd_majelis = '$kode'");
    
    echo "<script>
            alert('data berhasil diedit!');
            document.location.href = 'DataMajelis.php';
          </script> ";
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Edit Data Majelis</title>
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
      $hasil = mysqli_query($conn, "SELECT * FROM TBL_MAJELIS WHERE kd_majelis = '$kode'");
      $baris = mysqli_fetch_array($hasil);
    ?>
  <form method="post" action="" enctype="multipart/form-data">
      <div class="formDaftar">
        <h1>Edit Data</h1>
        <div class="form">
          <div class="filebox">
            <div class="details">
              <p>Foto Profile</p>
            </div>
            <input type="file" name="gambar" id="gambar"/>
          </div>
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
                    required="required"
                    <?php if($baris['jenis_kelamin'] == "Perempuan")
                    echo "checked";
                    ?>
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
                  <input type="radio" name="baptis" id="sudah" value="Sudah" required="required" 
                  <?php if($baris['baptis'] == "Sudah")
                    echo "checked";
                    ?>
                  <label for="sudah">Sudah</label>
                </div>
                <div class="rdb">
                  <input type="radio" name="baptis" id="belum" value="Belum" required="required"
                  <?php if($baris['baptis'] == "Belum")
                    echo "checked";
                    ?>
                  <label for="belum">Belum</label>
                </div>
              </div>
            </div>
          </div>
          <div class="cboBox">
            <div class="details">
                <p>Majelis</p>
                <span>Wajib dipilih</span>
            </div>
            <select name="majelis" id="majelis">
            <option value="none">--Pilih Majelis--</option>
              <option value="Ketua Majelis" <?php if($baris['majelis'] == "Ketua Majelis" ) { echo "selected"; } ?> >Ketua Majelis</option>
              <option value="Sekretaris Majelis" <?php if($baris['majelis'] == "Sekretaris Majelis" ) { echo "selected"; } ?>>Sekretaris Majelis</option>
              <option value="Bendahara Majelis" <?php if($baris['majelis'] == "Bendahara Majelis" ) { echo "selected"; } ?>>Bendahara Majelis</option>
              <option value="Diakonia" <?php if($baris['majelis'] == "Diakonia" ) { echo "selected"; } ?>>Diakonia</option>
              <option value="Pendalaman Alkitab" <?php if($baris['majelis'] == "Pendalaman Alkitab" ) { echo "selected"; } ?>>Pendalaman Alkitab</option>
              <option value="Perlengkapan" <?php if($baris['majelis'] == "Perlengkapan" ) { echo "selected"; } ?>>Perlengkapan</option>
              <option value="Komisi Sekolah Minggu" <?php if($baris['majelis'] == "Komisi Sekolah Minggu" ) { echo "selected"; } ?>>Komisi Sekolah Minggu</option>
              <option value="Komisi Pemuda/Remaja" <?php if($baris['majelis'] == "Komisi Pemuda/Remaja" ) { echo "selected"; } ?>>Komisi Pemuda/Remaja</option>
              <option value="Komisi Kaum Bapak" <?php if($baris['majelis'] == "Komisi Kaum Bapak" ) { echo "selected"; } ?>>Komisi Kaum Bapak</option>
              <option value="Komisi Kaum Ibu" <?php if($baris['majelis'] == "Komisi Kaum Ibu" ) { echo "selected"; } ?>>Komisi Kaum Ibu</option>
            </select>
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
            > <?= $baris['alamat'] ?> </textarea>
          </div>
          <div class="textAreaBox">
            <div class="details">
              <p>Keterangan</p>
            </div>
            <textarea
              name="keterangan"
              id="keterangan"
              placeholder="Masukkan Keterangan"
            > <?= $baris['keterangan'] ?> </textarea>
          </div>
          <div class="two-column">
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
            <div class="textBox">
                <div class="details">
                <p>Instagram</p>
                <span>Wajib diisi</span>
                </div>
                <input
                type="text"
                name="ig"
                placeholder="Masukkan link instagram"
                value="<?= $baris['instagram'] ?>"
                
                />
            </div>
          </div>
          <div class="two-column">
            <div class="textBox">
                <div class="details">
                <p>Youtube</p>
                <span>Wajib diisi</span>
                </div>
                <input
                type="text"
                name="yt"
                placeholder="Masukkan link youtube"
                value="<?= $baris['youtube'] ?>"
                
                />
            </div>
            <div class="textBox">
                <div class="details">
                <p>TikTok</p>
                <span>Wajib diisi</span>
                </div>
                <input
                type="text"
                name="tiktok"
                placeholder="Masukkan link tiktok"
                value="<?= $baris['tiktok'] ?>"
                
                />
            </div>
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
