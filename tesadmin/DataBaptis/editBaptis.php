<?php
  include '../koneksi.php';
  $nmr = $_GET['id'];

  if (isset($_POST['simpan'])) {
    $nomor = $_POST['nomor'];
    $noBaptis = $_POST['nomorBaptis'];
    $tanggal_daftar = $_POST['tglDaftar'];
    $tanggal_dibaptis = $_POST['tglBaptis'];
    $pembaptis = $_POST['pembaptis'];
    $nama = $_POST['nama'];
    $tempat_lahir = $_POST['tempatL'];
    $tanggal_lahir = $_POST['tanggalL'];
    $no_WA = $_POST['noWA'];
    $alamat = $_POST['alamat'];
    $nama_ayah = $_POST['namaAyah'];
    $nama_ibu = $_POST['namaIbu'];
    $asal_gereja = $_POST['gereja'];

    $update = mysqli_query($conn, "UPDATE TBL_DAFTARBAPTIS SET nomor = '$nomor',no_baptis = '$noBaptis', tgl_daftar = '$tanggal_daftar',tgl_dibaptis = '$tanggal_dibaptis'
              ,nama_pembaptis = '$pembaptis',nama = '$nama',tempat_lahir = '$tempat_lahir',tgl_lahir = '$tanggal_lahir',no_wa = '$no_WA',alamat = '$alamat'
              ,nama_ayah = '$nama_ayah',nama_ibu = '$nama_ibu',asal_gereja = '$asal_gereja' WHERE nomor = '$nmr'");
    
    if (mysqli_affected_rows($conn) > 0) {
      echo "
        <script>
          alert('data berhasil diupdate!');
          document.location.href = 'DataBaptis.php';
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
    <title>Edit Data Baptis</title>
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
      $hasil = mysqli_query($conn, "SELECT * FROM TBL_DAFTARBAPTIS WHERE NOMOR = '$nmr'");
      $baris = mysqli_fetch_array($hasil);
    ?>
    <form method="post">
      <div class="formDaftar">
        <h1>Edit Data</h1>
        <div class="form">
          <div class="two-column">
          <div class="textBox">
            <div class="details">
              <p>Nomor</p>
              <span>Wajib diisi</span>
            </div>
            <input
              type="text"
              name="nomor"
              placeholder="Masukkan nomor"
              value="<?= $baris['nomor'] ?>"
            />
          </div>  
          <div class="textBox">
            <div class="details">
              <p>Nomor Baptis</p>
              <span>Wajib diisi</span>
            </div>
            <input
              type="text"
              name="nomorBaptis"
              placeholder="Masukkan nomor baptis"
              value="<?= $baris['no_baptis'] ?>"
            />
          </div>  
          </div>
          <div class="two-column">
            <div class="textBox">
              <div class="details">
                <p>Tanggal Daftar</p>
                <span>Wajib diisi</span>
              </div>
              <input
                type="date"
                name="tglDaftar"
                placeholder="Masukkan tanggal daftar"
                value="<?= $baris['tgl_daftar'] ?>"
              />
            </div>
            <div class="textBox">
              <div class="details">
                <p>Tanggal diBaptis</p>
                <span>Wajib diisi</span>
              </div>
              <input
                type="date"
                name="tglBaptis"
                placeholder="Masukkan tanggal dibaptis"
                value="<?= $baris['tgl_dibaptis'] ?>"
              />
            </div>
          </div>
          <div class="textBox">
            <div class="details">
              <p>Nama Pembaptis</p>
              <span>Wajib diisi</span>
            </div>
            <input
              type="text"
              name="pembaptis"
              placeholder="Masukkan nama pembaptis"
              value="<?= $baris['nama_pembaptis'] ?>"
            />
          </div>
          <div class="line"></div>
          <div class="textBox">
            <div class="details">
              <p>Nama</p>
              <span>Wajib diisi</span>
            </div>
            <input
              type="text"
              name="nama"
              placeholder="Masukkan nama"
              value="<?= $baris['nama'] ?>"
              required
            />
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
                placeholder="Masukkan tempat lahir"
                value="<?= $baris['tempat_lahir'] ?>"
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
                placeholder="Masukkan tanggal lahir"
                value="<?= $baris['tgl_lahir'] ?>"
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
                placeholder="Masukkan nomor whatsapp aktif"
                value="<?= $baris['no_wa'] ?>"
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
                    <?php if ($baris['asal_gereja'] == "Sola Gratia") {
                    echo "checked"; } ?>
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
                    <?php if ($baris['asal_gereja'] == "Luar Sola Gratia") {
                    echo "checked"; } ?>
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
            ><?= $baris['alamat'] ?></textarea>
          </div>
          <div class="textBox">
            <div class="details">
              <p>Nama Ayah</p>
              <span>Wajib diisi</span>
            </div>
            <input
              type="text"
              name="namaAyah"
              placeholder="Masukkan nama ayah"
              value="<?= $baris['nama_ayah'] ?>"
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
              placeholder="Masukkan nama ibu"
              value="<?= $baris['nama_ibu'] ?>"
              required
            />
          </div>
        </div>
        <div class="button-container">
          <input type="submit" name="simpan" id="simpan" value="Simpan"/>
          <input
            type="button"
            name="kembali"
            id="kembali"
            onclick = "history.back()"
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
