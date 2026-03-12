<?php
session_start();
include 'koneksi.php';

$proses = isset($_GET['pros']) ? $_GET['pros'] : '';

// Hanya admin yang boleh create, update, delete
if (in_array($proses, ['create','update','delete']) && $_SESSION['role'] != 'admin') {
    die("Akses ditolak! Hanya admin yang bisa melakukan operasi ini.");
}

if ($proses=='create') {
    if(isset($_POST['submit'])) {
        $tgl = $_POST['thn'] . '-' . $_POST['bln'] . '-' . $_POST['tgl'];
        $hobies = implode(",", $_POST['hobi']);
        $sql = mysqli_query($db, "INSERT INTO mahasiswa (nim,nama_mhs,tgl_lahir,prodi,email,no_telp,jekel,hobies,alamat) 
         VALUES ('$_POST[nim]','$_POST[nama]','$tgl','$_POST[prodi]','$_POST[email]','$_POST[notelp]','$_POST[jekel]','$hobies','$_POST[alamat]')");
        if ($sql) {
            echo "<script>window.location='index.php?p=mhs'</script>";
        }
    }
}

if ($proses == 'update') {
    if (isset($_POST['submit'])) {
        $tgl = $_POST['thn'] . '-' . $_POST['bln'] . '-' . $_POST['tgl'];
        $hobies = isset($_POST['hobi']) ? implode(",", $_POST['hobi']) : '';
        $sql = mysqli_query($db, "UPDATE mahasiswa SET
            nim='$_POST[nim]',
            nama_mhs='$_POST[nama]',
            tgl_lahir='$tgl',
            prodi='$_POST[prodi]',
            email='$_POST[email]',
            no_telp='$_POST[notelp]',
            jekel='$_POST[jekel]',
            hobies='$hobies',
            alamat='$_POST[alamat]'
            WHERE id='$_GET[id]'");

        if($sql){
            echo "<script>window.location='index.php?p=mhs'</script>";
        } else {
            echo "Gagal update: ".mysqli_error($db);
        }
    }
}

if ($proses=='delete') {
    $hapus = mysqli_query($db,"DELETE FROM mahasiswa WHERE id='$_GET[id]'");
    if ($hapus) {
        header('location:index.php?p=mhs');
    }
}
