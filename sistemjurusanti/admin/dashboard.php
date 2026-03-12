<?php
session_start();
if (!isset($_SESSION['user'])) {
  echo "<script>alert('Silahkan login untuk mengakses halaman ini!');</script>";
  echo "<script>window.location='../login.php';</script>";
  exit;
}
?>

<!doctype html>
<html lang="en" data-bs-theme="auto">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard | APP TEKOMA</title>

  <!-- Bootstrap CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <!-- Dashboard Custom CSS -->
  <style>
    body {
      font-size: .875rem;
    }

    .sidebar {
      position: fixed;
      top: 0;
      bottom: 0;
      left: 0;
      z-index: 100;
      padding: 48px 0 0;
      box-shadow: inset -1px 0 0 rgba(0, 0, 0, .1);
    }

    .sidebar-sticky {
      position: relative;
      top: 0;
      height: calc(100vh - 48px);
      padding-top: .5rem;
      overflow-x: hidden;
      overflow-y: auto;
    }

    .sidebar .nav-link {
      font-weight: 500;
      color: #333;
    }

    .sidebar .nav-link.active {
      color: #0d6efd;
    }

    main {
      margin-left: 250px;
    }
  </style>
</head>

<body>
  <header class="navbar navbar-dark sticky-top bg-dark flex-md-nowrap p-0 shadow">
    <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 fs-6" href="#">APP TEKOMA</a>
    <div class="navbar-nav">
      <div class="nav-item text-nowrap">
        <a class="nav-link px-3" href="../logout.php">Logout</a>
      </div>
    </div>
  </header>

  <div class="container-fluid">
    <div class="row">
      <!-- Sidebar -->
      <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-body-tertiary sidebar collapse">
        <div class="position-sticky pt-3 sidebar-sticky">
          <ul class="nav flex-column">
            <li class="nav-item">
              <a class="nav-link <?= (!isset($_GET['p']) || $_GET['p'] == 'home') ? 'active' : '' ?>" href="dashboard.php">
                <i class="bi bi-house-fill"></i> Dashboard
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= ($_GET['p'] ?? '') == 'mhs' ? 'active' : '' ?>" href="dashboard.php?p=mhs">
                <i class="bi bi-people-fill"></i> Mahasiswa
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= ($_GET['p'] ?? '') == 'prodi' ? 'active' : '' ?>" href="dashboard.php?p=prodi">
                <i class="bi bi-building"></i> Prodi
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= ($_GET['p'] ?? '') == 'dosen' ? 'active' : '' ?>" href="dashboard.php?p=dosen">
                <i class="bi bi-person-badge"></i> Dosen
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= ($_GET['p'] ?? '') == 'kategori' ? 'active' : '' ?>" href="dashboard.php?p=kategori">
                <i class="bi bi-graph-up"></i> Kategori
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= ($_GET['p'] ?? '') == 'berita' ? 'active' : '' ?>" href="dashboard.php?p=berita">
                <i class="bi bi-newspaper"></i> Berita
              </a>
            </li>
          </ul>

          <hr>

          <ul class="nav flex-column mb-auto">
            <li class="nav-item">
              <a class="nav-link" href="#">
                <i class="bi bi-gear"></i> Settings
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-danger" href="../logout.php">
                <i class="bi bi-door-closed"></i> Logout
              </a>
            </li>
          </ul>
        </div>
      </nav>

      <!-- Main content -->
      <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
        <?php
        $page = $_GET['p'] ?? 'home';

        $filePath = match ($page) {
          'home' => 'home.php',
          'mhs' => 'mahasiswa.php',
          'prodi' => 'prodi.php',
          'dosen' => 'dosen.php',
          'kategori' => 'kategori.php',
          'berita' => 'berita.php',
          default => null
        };

        if ($filePath && file_exists($filePath)) {
          include $filePath;
        } else {
          echo "<div class='alert alert-danger mt-4'>Halaman tidak ditemukan!</div>";
        }
        ?>
      </main>
    </div>
  </div>

  <!-- Bootstrap Bundle JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>