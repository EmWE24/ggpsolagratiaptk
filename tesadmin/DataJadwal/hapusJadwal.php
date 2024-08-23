<?php
    include '../koneksi.php';
    $kode = $_GET['id'];

    $hapus = mysqli_query($conn, "DELETE FROM TBL_JADWAL WHERE kd_jadwal = '$kode'");
    if (mysqli_affected_rows($conn) > 0) {
        echo "
            <script>
              alert('data berhasil dihapus!');
              document.location.href = 'DataJadwal.php';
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