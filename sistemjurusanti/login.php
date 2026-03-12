<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($db, $_POST['username']);
    $password = mysqli_real_escape_string($db, $_POST['password']);

    $q = mysqli_query($db, "SELECT * FROM users WHERE username='$username'");
    $data = mysqli_fetch_assoc($q);

    if ($data) {
        if ($data['password'] === $password) { // Password belum di-hash
            $_SESSION['username'] = $data['username'];
            $_SESSION['role'] = $data['role'];
            header("Location: index.php");
            exit;
        }
    }

    $error = "Username atau password salah!";
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login Sistem Akademik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Poppins', sans-serif;
        }

        .login-card {
            width: 380px;
            background: #fff;
            border-radius: 20px;
            padding: 35px 30px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            animation: fadeIn 1s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-card h4 {
            text-align: center;
            color: #5e2ced;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .btn-login {
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            border: none;
            border-radius: 8px;
            color: white;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: linear-gradient(135deg, #2575fc, #6a11cb);
            transform: scale(1.05);
        }

        .form-control {
            border-radius: 8px;
            padding: 10px;
        }

        .alert {
            border-radius: 8px;
            padding: 10px;
            font-size: 14px;
        }

        .footer-text {
            text-align: center;
            font-size: 13px;
            color: #777;
            margin-top: 15px;
        }

        .footer-text a {
            color: #5e2ced;
            text-decoration: none;
        }

        .footer-text a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="login-card">
        <h4>🎓 Sistem Akademik</h4>
        <?php if (isset($error)) { ?>
            <div class="alert alert-danger text-center"><?= $error ?></div>
        <?php } ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Masukkan username..." required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password..." required>
            </div>
            <button class="btn btn-login w-100 mt-2">Masuk</button>
        </form>
        <div class="footer-text mt-3">
            <p>© 2025 Sistem Akademik | <a href="#">Politeknik Negeri Padang</a></p>
        </div>
    </div>
</body>

</html>