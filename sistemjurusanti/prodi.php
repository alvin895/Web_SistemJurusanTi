<?php
$view = isset($_GET['view']) ? $_GET['view'] : 'list';
switch ($view) {
    case 'list':
?>
<?php if ($_SESSION['role'] == 'admin') { ?>
<a href="index.php?p=prodi&view=input" class="btn btn-primary">Input Prodi</a>
<?php } ?>
<div class="row mt-3">
    <h2>List Prodi</h2>
    <table class="table table-bordered">
        <tr>
            <th>No</th>
            <th>Nama Prodi</th>
            <th>Keterangan</th>
            <?php if ($_SESSION['role'] == 'admin') { ?>
                <th>Aksi</th>
            <?php } ?>
        </tr>
        <?php
        include 'koneksi.php';
        $ambil = mysqli_query($db, "SELECT * FROM prodi");
        $no=1;
        while ($data=mysqli_fetch_array($ambil)) {
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $data['nama_prodi']; ?></td>
            <td><?= $data['keterangan']; ?></td>
            <?php if ($_SESSION['role'] == 'admin') { ?>
            <td>
                <a href="index.php?p=prodi&view=edit&id=<?= $data['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="proses_prodi.php?pros=delete&id=<?= $data['id']; ?>" 
                   class="btn btn-danger btn-sm" onclick="return confirm('Yakin akan menghapus data ?')">Hapus</a>
            </td>
            <?php } ?>
        </tr>
        <?php } ?>
    </table>
</div>
<?php
        break;
    case 'input':
        // hanya admin yang boleh input
        if ($_SESSION['role'] != 'admin') {
            echo "<div class='alert alert-danger'>Akses ditolak! Hanya admin yang bisa input data.</div>";
            break;
        }
?>
<div class="row">
    <div class="col-6">
        <h2>Input Prodi</h2>
        <form action="proses_prodi.php?pros=create" method="post">
            <div class="mb-3">
                <label class="form-label">Nama Prodi</label>
                <input type="text" class="form-control" name="nama_prodi" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <input type="text" class="form-control" name="keterangan" required>
            </div>
            <button type="submit" name="submit" class="btn btn-primary">Simpan</button>
            <button type="reset" class="btn btn-warning">Reset</button>
        </form>
    </div>
</div>
<?php
        break;
    case 'edit':
        // hanya admin yang boleh edit
        if ($_SESSION['role'] != 'admin') {
            echo "<div class='alert alert-danger'>Akses ditolak! Hanya admin yang bisa edit data.</div>";
            break;
        }
        include 'koneksi.php';
        $ambil = mysqli_query($db,"SELECT * FROM prodi WHERE id='$_GET[id]'");
        $data = mysqli_fetch_array($ambil);
?>
<div class="row">
    <div class="col-6">
        <h2>Edit Prodi</h2>
        <form action="proses_prodi.php?pros=update&id=<?=$data['id']?>" method="post">
            <div class="mb-3">
                <label class="form-label">Nama Prodi</label>
                <input type="text" class="form-control" name="nama_prodi" value="<?=$data['nama_prodi']?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <input type="text" class="form-control" name="keterangan" value="<?=$data['keterangan']?>" required>
            </div>
            <button type="submit" name="submit" class="btn btn-primary">Update</button>
            <button type="reset" class="btn btn-warning">Reset</button>
        </form>
    </div>
</div>
<?php
        break;
}
?>
