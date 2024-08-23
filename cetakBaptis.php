<?php
    require_once 'vendor/autoload.php';
    include 'koneksi.php';

    $nomor = $_GET['id'];
    $hasil = mysqli_query($conn, "SELECT * FROM TBL_DAFTARBAPTIS WHERE nomor = '$nomor'");
    $baris = mysqli_fetch_array($hasil);
    $templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor('AktaBaptis.docx');
    
    $no_baptis = $baris['no_baptis'];
    $pembaptis = $baris['nama_pembaptis'];
    $nama = $baris['nama'];
    $tempat_lahir = $baris['tempat_lahir'];
    $tgl = date_create($baris['tgl_lahir']);
    $tgl_lahir = date_format($tgl, 'd M Y');
    $alamat = $baris['alamat'];
    $nama_ayah = $baris['nama_ayah'];
    $nama_ibu = $baris['nama_ibu'];
    $asal_gereja = $baris['asal_gereja'];
    $hari_ini = date('d M Y');

    $templateProcessor->setValues(
        [
            'nomor' => "$nomor",
            'no_baptis' => "$no_baptis",
            'pembaptis' => "$pembaptis",
            'nama' => "$nama",
            'tempat_lahir' => "$tempat_lahir",
            'tanggal_lahir' => "$tgl_lahir",
            'alamat' => "$alamat",
            'nama_ayah' => "$nama_ayah",
            'nama_ibu' => "$nama_ibu",
            'hariIni' => "$hari_ini",
            'asal_gereja' => "$asal_gereja"
        ]
    );

    $pathToSave = 'aktaBaptis/Akta-Baptis-'.$nama.'.docx';
    $templateProcessor->saveAs($pathToSave);

    header('Content-Description: File Transfer');
    header('Content-Disposition: attachment; filename=Akta-Baptis-'.$nama.'.docx');
    header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');

    readfile($pathToSave);