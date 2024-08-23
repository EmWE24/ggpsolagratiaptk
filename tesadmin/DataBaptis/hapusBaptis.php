<?php
    include '../koneksi.php';
    $nmr = $_GET['id'];

    $hapus = mysqli_query($conn, "DELETE FROM TBL_DAFTARBAPTIS WHERE nomor = '$nmr'");
    if (mysqli_affected_rows($conn) > 0) {
        echo "
            <script>
              alert('data berhasil dihapus!');
              document.location.href = 'DataBaptis.php';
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