<?php
  include 'koneksi.php';

  if(isset($_GET['login'])){
    $user = $_GET['user'];
    $pass = $_GET['pass'];

    $query = mysqli_query($conn, "SELECT * FROM TBL_USER WHERE username = '$user' AND password = '$pass'");
    $baris1 = mysqli_fetch_array($query);

    if(mysqli_affected_rows($conn) > 0){
      echo "
      <script>
        alert ('Berhasil Login !');
        document.location.href = 'tesadmin/admin.php ? id=".$baris1['kd_majelis']."';
      </script> ";

    } else {
      echo "
      <script>
        alert ('Gagal Login !');
        document.location.href = 'login.html';
      </script> ";
    }
  }
?>