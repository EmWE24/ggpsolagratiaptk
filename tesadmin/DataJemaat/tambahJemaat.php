<?php
  include '../koneksi.php';
  
  if (isset($_POST['tambah'])){
    $queryKode = mysqli_query($conn, 'SELECT right(max(kd_jemaat),3) as kode FROM tbl_jemaat');
    $hasil = mysqli_fetch_array($queryKode);
    $kd_jemaat = "JMT".substr("000", strlen((int)$hasil['kode'] + 1)).(int)$hasil['kode'] + 1;

    $nama = $_POST['nama'];
    $tempat_lahir = $_POST['tempatL'];
    $tanggal_lahir = $_POST['tanggalL'];
    $jenis_kelamin = $_POST['jk'];
    $nama_ayah = $_POST['namaAyah'];
    $nama_ibu = $_POST['namaIbu'];
    $alamat = $_POST['alamat'];
    $no_WA = $_POST['noWA'];
    $baptis = $_POST['baptis'];

    $queryTambah = mysqli_query($conn, "INSERT INTO tbl_jemaat VALUES ('$kd_jemaat','$nama','$tempat_lahir','$tanggal_lahir','$jenis_kelamin','$nama_ayah','$nama_ibu','$alamat','$no_WA','$baptis')");
    
    if (mysqli_affected_rows($conn) > 0) {
      echo "
        <script>
          alert('Terima kasih telah mendaftar sebagai jemaat GGP Sola Gratia. Admin kami akan segera menghubungi Anda untuk memberikan informasi lebih lanjut. Jika ada pertanyaan, jangan ragu untuk menghubungi kami. Tuhan memberkati !');
          document.location.href = 'DataJemaat.php';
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
    <title>Tambah Data Baptis</title>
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
  <form method="post">
      <div class="formDaftar">
        <h1>Input Data</h1>
        <div class="form">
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
          <div class="textBox">
            <div class="details">
              <p>Nama Ayah</p>
              <span>Wajib diisi</span>
            </div>
            <input type="text" name="namaAyah" placeholder="Masukkan nama ayah" required />
          </div>
          <div class="textBox">
            <div class="details">
              <p>nama ibu</p>
              <span>Wajib diisi</span>
            </div>
            <input type="text" name="namaIbu" placeholder="Masukkan nama ibu" required />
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
