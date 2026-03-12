<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = mysqli_query($db, "SELECT * FROM users WHERE username='$username'");
    $user = mysqli_fetch_assoc($sql);

    if ($user) {
        // jika password cocok (MD5 atau password_hash)
        if (md5($password) == $user['password']) {
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            header("Location: index.php");
        } else {
            $_SESSION['error'] = "Password salah!";
            header("Location: login.php");
        }
    } else {
        $_SESSION['error'] = "Username tidak ditemukan!";
        header("Location: login.php");
    }
}
?>
