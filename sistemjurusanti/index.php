<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// =========================
// Tambahan: Judul dinamis
// =========================
$page = isset($_GET['p']) ? $_GET['p'] : 'home';
switch ($page) {
    case 'mhs':
        $judulHalaman = 'Mahasiswa';
        break;
    case 'prodi':
        $judulHalaman = 'Program Studi';
        break;
    case 'adminpanel':
        $judulHalaman = 'Admin Panel';
        break;
    default:
        $judulHalaman = 'Dashboard';
        break;
}
?>

<!doctype html>
<html lang="en" data-bs-theme="auto">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Informasi Akademik</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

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

        @media (max-width: 767.98px) {
            .sidebar {
                top: 5rem;
            }
        }

        .sidebar-sticky {
            height: calc(100vh - 48px);
            overflow-x: hidden;
            overflow-y: auto;
        }

        .sidebar .nav-link {
            font-weight: 500;
            color: #333;
        }

        /* Tambahan agar sidebar aktif terlihat */
        .sidebar .nav-link.active {
            color: #fff;
            background-color: #6f42c1;
        }

        .navbar-brand {
            padding-top: .75rem;
            padding-bottom: .75rem;
            background-color: rgba(0, 0, 0, .25);
            box-shadow: inset -1px 0 0 rgba(0, 0, 0, .25);
        }

        /* Tombol mode toggle ungu */
        .bd-mode-toggle {
            z-index: 1500;
            position: fixed;
            right: 1rem;
            bottom: 1rem;
        }

        .bd-mode-toggle .btn {
            background-color: #6f42c1;
            color: #fff;
            border-radius: 50%;
            padding: 0.75rem;
            font-size: 1.25rem;
            box-shadow: 0 4px 10px rgba(0, 0, 0, .2);
        }

        .bd-mode-toggle .dropdown-menu {
            min-width: 10rem;
        }
    </style>
</head>

<body>
    <header class="navbar navbar-dark sticky-top bg-dark flex-md-nowrap p-0 shadow">
        <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 fs-6" href="#">Sistem Akademik</a>
        <div class="navbar-nav">
            <div class="nav-item text-nowrap">
                <span class="text-white me-3 px-3">
                    Halo, <?= $_SESSION['username']; ?> (<?= $_SESSION['role']; ?>)
                </span>
                <a class="nav-link px-3 text-white" href="logout.php">Sign out</a>
            </div>
        </div>
    </header>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
                <div class="position-sticky pt-3 sidebar-sticky">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link <?= ($page == 'home') ? 'active' : '' ?>" href="index.php">
                                <i class="bi bi-house"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($page == 'mhs') ? 'active' : '' ?>" href="index.php?p=mhs">
                                <i class="bi bi-people"></i> Mahasiswa
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($page == 'prodi') ? 'active' : '' ?>" href="index.php?p=prodi">
                                <i class="bi bi-journal-text"></i> Prodi
                            </a>
                        </li>
                        <?php if ($_SESSION['role'] == 'admin') { ?>
                            <li class="nav-item">
                                <a class="nav-link <?= ($page == 'adminpanel') ? 'active' : '' ?>" href="index.php?p=adminpanel">
                                    <i class="bi bi-gear"></i> Admin Panel
                                </a>
                            </li>
                        <?php } ?>
                    </ul>

                    <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
                        <span>Saved Reports</span>
                        <a class="link-secondary" href="#" aria-label="Add a new report"><i class="bi bi-plus-circle"></i></a>
                    </h6>
                    <ul class="nav flex-column mb-2">
                        <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-file-earmark"></i> Current month</a></li>
                        <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-file-earmark"></i> Last quarter</a></li>
                        <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-file-earmark"></i> Social engagement</a></li>
                        <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-file-earmark"></i> Year-end sale</a></li>
                    </ul>

                    <hr>
                    <ul class="nav flex-column mb-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="#"><i class="bi bi-sliders"></i> Settings</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-danger" href="logout.php"><i class="bi bi-door-closed"></i> Logout</a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <!-- Ubah bagian ini jadi dinamis -->
                    <h1 class="h2"><?= $judulHalaman; ?></h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary">Share</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary">Export</button>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary dropdown-toggle">
                            <i class="bi bi-calendar3"></i> This week
                        </button>
                    </div>
                </div>

                <div class="alert alert-info">
                    Halo <b><?= $_SESSION['username']; ?></b>, Anda login sebagai <b><?= $_SESSION['role']; ?></b>.
                </div>

                <?php
                // Halaman dinamis tetap sama
                if ($page == 'home') include 'home.php';
                if ($page == 'mhs') include 'mahasiswa.php';
                if ($page == 'prodi') include 'prodi.php';
                if ($page == 'adminpanel') include 'adminpanel.php';
                ?>
            </main>
        </div>
    </div>

    <!-- DROPDOWN UNGU UNTUK MENGUBAH MODE WARNA -->
    <div class="dropdown bd-mode-toggle">
        <button class="btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Ubah tampilan warna">
            <i class="bi bi-palette"></i>
        </button>
        <ul class="dropdown-menu dropdown-menu-end shadow">
            <li>
                <h6 class="dropdown-header">Theme Mode</h6>
            </li>
            <li><button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="light">
                    <i class="bi bi-sun me-2"></i> Light
                </button></li>
            <li><button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="dark">
                    <i class="bi bi-moon-stars me-2"></i> Dark
                </button></li>
            <li><button type="button" class="dropdown-item d-flex align-items-center active" data-bs-theme-value="auto">
                    <i class="bi bi-circle-half me-2"></i> Auto
                </button></li>
        </ul>
    </div>

    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Script untuk Theme Mode Switcher -->
    <script>
        (() => {
            const storedTheme = localStorage.getItem('theme')
            const getPreferredTheme = () => {
                if (storedTheme) return storedTheme
                return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'
            }
            const setTheme = theme => {
                document.documentElement.setAttribute('data-bs-theme', theme)
            }
            setTheme(getPreferredTheme())
            const showActiveTheme = theme => {
                document.querySelectorAll('[data-bs-theme-value]').forEach(button => {
                    button.classList.remove('active')
                    if (button.getAttribute('data-bs-theme-value') === theme) {
                        button.classList.add('active')
                    }
                })
            }
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
                if (getPreferredTheme() === 'auto') setTheme('auto')
            })
            document.querySelectorAll('[data-bs-theme-value]').forEach(button => {
                button.addEventListener('click', () => {
                    const theme = button.getAttribute('data-bs-theme-value')
                    localStorage.setItem('theme', theme)
                    setTheme(theme)
                    showActiveTheme(theme)
                })
            })
            showActiveTheme(getPreferredTheme())
        })()
    </script>
</body>

</html>