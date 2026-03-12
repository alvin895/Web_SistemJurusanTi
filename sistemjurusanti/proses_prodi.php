<?php
session_start();
include 'koneksi.php';

$proses = isset($_GET['pros']) ? $_GET['pros'] : '';

// 🔒 Hanya admin yang boleh CRUD
if (in_array($proses, ['create', 'update', 'delete']) && $_SESSION['role'] != 'admin') {
    echo "<script>
        alert('Akses ditolak! Hanya admin yang bisa melakukan operasi ini.');
        window.location.href = 'index.php?p=prodi';
    </script>";
    exit;
}

if ($proses == 'create') {
    if (isset($_POST['submit'])) {
        // Cek apakah nama_prodi sudah ada
        $cek = mysqli_query($db, "SELECT * FROM prodi WHERE nama_prodi='$_POST[nama_prodi]'");
        if (mysqli_num_rows($cek) > 0) {
            echo "<script>
                alert('Nama prodi sudah terdaftar!');
                window.location.href = 'index.php?p=prodi&view=input';
            </script>";
            exit;
        }

        // Insert data baru
        $sql = mysqli_query($db, "INSERT INTO prodi (nama_prodi, keterangan)
                                  VALUES ('$_POST[nama_prodi]', '$_POST[keterangan]')");

        if ($sql) {
            echo "<script>
                alert('Data prodi berhasil disimpan!');
                window.location='index.php?p=prodi';
            </script>";
        } else {
            echo "Gagal insert: " . mysqli_error($db);
        }
    }
}

if ($proses == 'update') {
    if (isset($_POST['submit'])) {
        // Cek duplikasi nama prodi lain
        $cek = mysqli_query($db, "SELECT * FROM prodi WHERE nama_prodi='$_POST[nama_prodi]' AND id!='$_GET[id]'");
        if (mysqli_num_rows($cek) > 0) {
            echo "<script>
                alert('Nama prodi sudah digunakan!');
                window.location.href = 'index.php?p=prodi&view=edit&id=$_GET[id]';
            </script>";
            exit;
        }

        // Update data
        $sql = mysqli_query($db, "UPDATE prodi SET 
            nama_prodi='$_POST[nama_prodi]', 
            keterangan='$_POST[keterangan]'
            WHERE id='$_GET[id]'");

        if ($sql) {
            echo "<script>
                alert('Data prodi berhasil diperbarui!');
                window.location='index.php?p=prodi';
            </script>";
        } else {
            echo "Gagal update: " . mysqli_error($db);
        }
    }
}

if ($proses == 'delete') {
    // 🔍 Cek apakah prodi masih dipakai di tabel mahasiswa
    $cek_fk = mysqli_query($db, "SELECT COUNT(*) AS jml FROM mahasiswa WHERE prodi='$_GET[id]'");
    $data_fk = mysqli_fetch_assoc($cek_fk);

    if ($data_fk['jml'] > 0) {
        echo "<script>
            alert('Gagal menghapus! Masih ada mahasiswa yang terdaftar di prodi ini.');
            window.location.href = 'index.php?p=prodi';
        </script>";
        exit;
    }

    // Lanjut hapus jika aman
    $hapus = mysqli_query($db, "DELETE FROM prodi WHERE id='$_GET[id]'");

    if ($hapus) {
        echo "<script>
            alert('Data prodi berhasil dihapus!');
            window.location.href = 'index.php?p=prodi';
        </script>";
    } else {
        echo "Gagal hapus: " . mysqli_error($db);
    }
}
?>