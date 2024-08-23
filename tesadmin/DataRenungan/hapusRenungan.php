<?php
    include '../koneksi.php';
    $kode = $_GET['id'];

    $hapus = mysqli_query($conn, "DELETE FROM TBL_RENUNGAN WHERE kd_renungan = '$kode'");
    if (mysqli_affected_rows($conn) > 0) {
        echo "
            <script>
              alert('data berhasil dihapus!');
              document.location.href = 'DataRenungan.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('data gagal dihapus!');
            </script>
        ";
    }
?>