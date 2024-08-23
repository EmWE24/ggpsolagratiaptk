<?php
  include '../koneksi.php';
  
  if (isset($_POST['tambah'])){
    $nama = $_POST['nama'];
    $tanggal_daftar = date('Y-m-d');
    $tanggal_dibaptis = date('Y-m-d', strtotime("+3 month"));
    $tempat_lahir = $_POST['tempatL'];
    $tanggal_lahir = $_POST['tanggalL'];
    $no_WA = $_POST['noWA'];
    $alamat = $_POST['alamat'];
    $nama_ayah = $_POST['namaAyah'];
    $nama_ibu = $_POST['namaIbu'];
    $asal_gereja = $_POST['gereja'];
    $izin = 'true';

    $queryNomor = mysqli_query($conn, "SELECT max(nomor) as nomor FROM tbl_daftarbaptis");
    $nomorArray = mysqli_fetch_array($queryNomor);
    $nomor = substr("0000", strlen((int)$nomorArray['nomor']+1)).(int)$nomorArray['nomor']+1;

    $queryTambah = mysqli_query($conn, "INSERT INTO tbl_daftarbaptis(nomor,tgl_daftar,tgl_dibaptis,nama,tempat_lahir,tgl_lahir,no_wa,alamat,nama_ayah,nama_ibu,asal_gereja,diizinkan) VALUES ('$nomor','$tanggal_daftar','$tanggal_dibaptis','$nama','$tempat_lahir','$tanggal_lahir','$no_WA','$alamat','$nama_ayah','$nama_ibu','$asal_gereja','$izin')");
    
    if (mysqli_affected_rows($conn) > 0) {
      echo "
        <script>
          alert('Terima kasih telah mendaftar untuk baptisan di GGP Sola Gratia. Kami sangat bersemangat untuk mendukung langkah iman Anda. Admin kami akan segera menghubungi Anda untuk memberikan informasi lebih lanjut mengenai persiapan dan jadwal baptisan. Jika ada pertanyaan, jangan ragu untuk menghubungi kami. Tuhan memberkati !');
          document.location.href = 'DataBaptis.php';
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
            <input
              type="text"
              name="nama"
              id="nama"
              placeholder="Masukkan nama"
              list="jemaat"
              autocomplete="off"
              required
            />
            <datalist id="jemaat" >
              <?php
                $hasil = mysqli_query($conn,'SELECT * FROM TBL_JEMAAT WHERE baptis = "belum"');
                while($baris = mysqli_fetch_array($hasil)) :
                  echo"<option value=".$baris['nama'].">".$baris['kd_jemaat']."</option>";
                endwhile;
              ?>
            </datalist>
          </div>
          <div class="two-column">
            <div class="textBox">
              <div class="details">
                <p>Tempat Lahir</p>
                <span>Wajib diisi</span>
              </div>
              <input
                type="text"
                name="tempatL"
                id="tempatL"
                placeholder="Masukkan tempat lahir"
                required
              />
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
                value="<?= $baris2['tempat_lahir'] ?>"
                required
              />
            </div>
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
                id="noWA"
                placeholder="Masukkan nomor whatsapp aktif"
                required
              />
            </div>
            <div class="rdbBox">
              <div class="details">
                <p>Gereja</p>
                <span>Wajib diisi</span>
              </div>
              <div class="rdb-container">
                <div class="rdb">
                  <input
                    type="radio"
                    name="gereja"
                    id="solaGratia"
                    value="Sola Gratia"
                    required="required"
                  />
                  <label for="solaGratia">Sola Gratia</label>
                </div>
                <div class="rdb">
                  <input
                    type="radio"
                    name="gereja"
                    id="luarSolaGratia"
                    value="Luar Sola Gratia"
                    required="required"
                  />
                  <label for="luarSolaGratia">Luar Sola Gratia</label>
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
              <p>Nama Ayah</p>
              <span>Wajib diisi</span>
            </div>
            <input
              type="text"
              name="namaAyah"
              id="namaAyah"
              placeholder="Masukkan nama ayah"
              required
            />
          </div>
          <div class="textBox">
            <div class="details">
              <p>nama ibu</p>
              <span>Wajib diisi</span>
            </div>
            <input
              type="text"
              name="namaIbu"
              id="namaIbu"
              placeholder="Masukkan nama ibu"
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
