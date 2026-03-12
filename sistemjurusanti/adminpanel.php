<?php
include 'koneksi.php';
?>

<div class="container mt-4">
    <h2 class="mb-4 text-primary"><i class="bi bi-gear"></i> Admin Panel</h2>

    <!-- Data Mahasiswa -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-primary text-white">
            <i class="bi bi-people"></i> Data Mahasiswa
        </div>
        <div class="card-body">
            <?php
            $queryMahasiswa = mysqli_query($db, "SELECT * FROM mahasiswa ORDER BY id DESC");

            if ($queryMahasiswa && mysqli_num_rows($queryMahasiswa) > 0) {
            ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-dark text-center">
                            <tr>
                                <th>No</th>
                                <th>NIM</th>
                                <th>Nama</th>
                                <th>Program Studi</th>
                                <th>Email</th>
                                <th>No. Telp</th>
                                <th>Jenis Kelamin</th>
                                <th>Hobi</th>
                                <th>Alamat</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            while ($mhs = mysqli_fetch_assoc($queryMahasiswa)) {
                                echo "
                                <tr>
                                    <td class='text-center'>{$no}</td>
                                    <td>{$mhs['nim']}</td>
                                    <td>{$mhs['nama_mhs']}</td>
                                    <td>{$mhs['prodi']}</td>
                                    <td>{$mhs['email']}</td>
                                    <td>{$mhs['no_telp']}</td>
                                    <td>{$mhs['jekel']}</td>
                                    <td>{$mhs['hobies']}</td>
                                    <td>{$mhs['alamat']}</td>
                                </tr>";
                                $no++;
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            <?php
            } else {
                echo "<div class='alert alert-warning'>Belum ada data mahasiswa.</div>";
            }
            ?>
        </div>
    </div>

    <!-- Data Program Studi -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-success text-white">
            <i class="bi bi-journal-text"></i> Data Program Studi
        </div>
        <div class="card-body">
            <?php
            $queryProdi = mysqli_query($db, "SELECT * FROM prodi ORDER BY id DESC");

            if ($queryProdi && mysqli_num_rows($queryProdi) > 0) {
            ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-dark text-center">
                            <tr>
                                <th>No</th>
                                <th>Nama Prodi</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            while ($prd = mysqli_fetch_assoc($queryProdi)) {
                                echo "
                                <tr>
                                    <td class='text-center'>{$no}</td>
                                    <td>{$prd['nama_prodi']}</td>
                                    <td>{$prd['keterangan']}</td>
                                </tr>";
                                $no++;
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            <?php
            } else {
                echo "<div class='alert alert-warning'>Belum ada data program studi.</div>";
            }
            ?>
        </div>
    </div>
</div>