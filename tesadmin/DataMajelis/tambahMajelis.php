<?php
  include '../koneksi.php';
  
  if (isset($_POST['tambah'])){
    $queryKode = mysqli_query($conn, 'SELECT right(max(kd_majelis),3) as kode FROM tbl_majelis');
    $hasil = mysqli_fetch_array($queryKode);
    $kd_majelis = "MJS".substr("000", strlen((int)$hasil['kode'] + 1)).(int)$hasil['kode'] + 1;

    $_FILES['gambar']['name'] = $kd_majelis . '.jpg';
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

    $queryTambah = mysqli_query($conn, "INSERT INTO tbl_majelis (kd_majelis, profile, nama, alamat, tempat_lahir, tanggal_lahir, jenis_kelamin, no_wa, majelis, instagram, youtube, tiktok, baptis, keterangan) VALUES ('$kd_majelis','$profile','$nama','$alamat','$tempat_lahir','$tanggal_lahir','$jenis_kelamin','$no_WA','$majelis','$ig','$yt','$tiktok','$baptis','$keterangan')");
    
    if (mysqli_affected_rows($conn) > 0) {
      echo "
        <script>
          alert('data berhasil ditambahkan!');
          document.location.href = 'DataMajelis.php';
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
              <p>Foto Profile</p>
            </div>
            <input type="file" name="gambar" id="gambar"/>
          </div>
          <div class="textBox">
            <div class="details">
              <p>Nama</p>
              <span>Wajib diisi</span>
            </div>
            <input type="text" name="nama" placeholder="Masukkan nama" required />
          </div>
          <div class="two-column">
            <div class="textBox">
              <div class="details">
                <p>Tempat Lahir</p>
                <span>Wajib diisi</span>
              </div>
              <input type="text" name="tempatL" placeholder="Masukkan tempat lahir" required />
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
                  <input type="radio" name="baptis" id="sudah" value="Sudah" required="required"/>
                  <label for="sudah">Sudah</label>
                </div>
                <div class="rdb">
                  <input type="radio" name="baptis" id="belum" value="Belum" required="required"/>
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
              <option value="Ketua Majelis">Ketua Majelis</option>
              <option value="Sekretaris Majelis">Sekretaris Majelis</option>
              <option value="Bendahara Majelis">Bendahara Majelis</option>
              <option value="Diakonia">Diakonia</option>
              <option value="Pendalaman Alkitab">Pendalaman Alkitab</option>
              <option value="Perlengkapan">Perlengkapan</option>
              <option value="Komisi Sekolah Minggu">Komisi Sekolah Minggu</option>
              <option value="Komisi Pemuda/Remaja">Komisi Pemuda/Remaja</option>
              <option value="Komisi Kaum Bapak">Komisi Kaum Bapak</option>
              <option value="Komisi Kaum Ibu">Komisi Kaum Ibu</option>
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
            ></textarea>
          </div>
          <div class="textAreaBox">
            <div class="details">
              <p>Keterangan</p>
            </div>
            <textarea
              name="keterangan"
              id="keterangan"
              placeholder="Masukkan Keterangan"
            ></textarea>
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
                
                />
            </div>
          </div>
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
