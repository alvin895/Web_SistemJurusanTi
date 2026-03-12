<?php
$view = isset($_GET['view']) ? $_GET['view'] : 'list';
switch ($view) {
    case 'list':
?>
<?php if ($_SESSION['role'] == 'admin') { ?>
<a href="index.php?p=mhs&view=input" class="btn btn-primary">Input Mahasiswa</a>
<?php } ?>
<div class="row">
    <h2>List Mahasiswa</h2>
    
    <table class="table table-bordered">
        <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama Mahasiswa</th>
            <th>Tanggal Lahir</th>
            <th>Prodi</th>
            <th>Email</th>
            <th>Jenis Kelamin</th>
            <th>No Telp</th>
            <th>Hobi</th>
            <th>Alamat</th>
            <?php if ($_SESSION['role'] == 'admin') { ?>
                <th>Aksi</th>
            <?php } ?>
        </tr>
        <?php
            include 'koneksi.php';
            $ambil = mysqli_query($db, "SELECT m.*, p.nama_prodi 
                            FROM mahasiswa m 
                            JOIN prodi p ON m.prodi = p.id");
            $no=1;
            while ($data=mysqli_fetch_array($ambil)) {      
        ?>      
        <tr>
            <td><?= $no; ?></td>
            <td><?= $data['nim']; ?></td>
            <td><?= $data['nama_mhs']; ?></td>
            <td><?= date('d-m-Y', strtotime($data['tgl_lahir'])); ?></td>
            <td><?= $data['nama_prodi']; ?></td>
            <td><?= $data['email']; ?></td>
            <td><?= ($data['jekel']=='L'?'Laki-laki':'Perempuan'); ?></td>
            <td><?= $data['no_telp']; ?></td>
            <td><?= $data['hobies']; ?></td>
            <td><?= $data['alamat']; ?></td>
            <?php if ($_SESSION['role'] == 'admin') { ?>
            <td>
                <a href="index.php?p=mhs&view=edit&id=<?= $data['id'];?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="proses_mahasiswa.php?pros=delete&id=<?= $data['id']; ?>" 
                class="btn btn-danger btn-sm" onclick="return confirm('Yakin akan menghapus data ?')">Hapus</a>
            </td>
            <?php } ?>
        </tr>

        <?php
        $no++;
         }
         ?>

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
    <div class="col-8">
        <h2>Input Mahasiswa</h2>
        <form action="proses_mahasiswa.php?pros=create" method="post">
            <div class="row mb-3">
                <label class="col-sm-4 col-form-label">Nim</label>
                <div class="col-sm-8">
                    <input type="number" class="form-control" name="nim">
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-4 col-form-label">Nama</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" name="nama">
                </div>
            </div>

            <div class="row mb-3">
                <label class="col-sm-4 col-form-label">Tanggal Lahir</label>
                <div class="col-sm-2">
                    <select name="tgl" class="form-control">
                        <option value="">--DD--</option>
                        <?php
                        for ($i = 1; $i <= 31; $i++) {
                            echo "<option value=" . $i . ">" . $i . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-sm-4">
                    <select name="bln" class="form-control">
                        <option value="">--MM--</option>
                        <?php
                        $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                        foreach ($bulan as $indexBulan => $namaBulan) {
                            echo "<option value=" . $indexBulan . ">" . $namaBulan . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-sm-2">
                    <select name="thn" class="form-control">
                        <option value="">--YY--</option>
                        <?php
                        for ($i = date('Y'); $i >= 1980; $i--) {
                            echo "<option value=" . $i . ">" . $i . "</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>


           <div class="row mb-3">
    <label class="col-sm-4 col-form-label">Prodi</label>
    <div class="col-sm-8">
        <select name="prodi" class="form-select">
            <option value="">-- Pilih Prodi --</option>
            <?php
            include 'koneksi.php';
            $qprodi = mysqli_query($db, "SELECT * FROM prodi");
            while ($p = mysqli_fetch_assoc($qprodi)) {
                echo "<option value='{$p['id']}'>{$p['nama_prodi']}</option>";
            }
            ?>
        </select>
    </div>
</div>



            <div class="row mb-3">
                <label class="col-sm-4 col-form-label">Jenis Kelamin</label>
                <div class="col-sm-8">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="jekel" value="L" checked>
                        <label class="form-check-label">
                            Laki-laki
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="jekel" value="P">
                        <label class="form-check-label">
                            Perempuan
                        </label>
                    </div>
                </div>

            </div>

            <div class="row mb-3">

                <label class="col-sm-4 col-form-label">Hobi</label>
                <div class="col-sm-8">

                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="hobi[]" value="Membaca">
                        <label class="form-check-label">
                            Membaca
                        </label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="hobi[]" value="Olahraga">
                        <label class="form-check-label">
                            Olahraga
                        </label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="hobi[]" value="Travelling">
                        <label class="form-check-label">
                            Travelling
                        </label>
                    </div>
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-4 col-form-label">Email</label>
                <div class="col-sm-8">
                    <input type="email" class="form-control" name="email">
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-4 col-form-label">No Telp</label>
                <div class="col-sm-8">
                    <input type="number" class="form-control" name="notelp">
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-4 col-form-label">Alamat</label>
                <div class="col-sm-8">
                    <textarea name="alamat" class="form-control" rows="5"></textarea>
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-4 col-form-label"></label>
                <div class="col-sm-8">

                    <input type="submit" name="submit" class="btn btn-primary">
                    <button type="reset" name="reset" class="btn btn-warning">Reset</button>
                </div>
            </div>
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
        $ambil=mysqli_query($db,"SELECT * FROM mahasiswa WHERE id='$_GET[id]'");
        $data_mhs=mysqli_fetch_array($ambil);
        $tgl= explode("-",$data_mhs['tgl_lahir']); // fix: jangan pakai $tgl_lahir string
        $hobies=explode(",",$data_mhs['hobies']);
?>
<div class="row">
    <div class="col-8">
        <h2>Edit Mahasiswa</h2>
        <form action="proses_mahasiswa.php?pros=update&id=<?=$data_mhs['id']?>" method="post">
            <div class="row mb-3">
                <label class="col-sm-4 col-form-label">Nim</label>
                <div class="col-sm-8">
                     <input type="hidden" class="form-control" name="id" value="<?=$data_mhs['id']?>">
                    <input type="number" class="form-control" name="nim"
                    value="<?=$data_mhs['nim']?>">
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-4 col-form-label">Nama</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" name="nama"
                     value="<?=$data_mhs['nama_mhs']?>">
                </div>
            </div>

            <div class="row mb-3">
                <label class="col-sm-4 col-form-label">Tanggal Lahir</label>
                <div class="col-sm-2">
                    <select name="tgl" class="form-control">
                        <option value="">--DD--</option>
                        <?php
                        for ($i = 1; $i <= 31; $i++) {
                            $selected=($tgl[2]==$i)?'selected':'';
                            echo "<option value='$i' $selected>$i</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-sm-4">
                    <select name="bln" class="form-control">
                        <option value="">--MM--</option>
                        <?php
                        $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                        foreach ($bulan as $indexBulan => $namaBulan) {
                             $selected=($tgl[1]==$indexBulan)?'selected':'';
                            echo "<option value='$indexBulan' $selected>$namaBulan</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-sm-2">
                    <select name="thn" class="form-control">
                        <option value="">--YY--</option>
                        <?php
                        for ($i = date('Y'); $i >= 1970; $i--) {
                             $selected=($tgl[0]==$i)?'selected':'';
                            echo "<option value='$i' $selected>$i</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>


          <div class="row mb-3">
    <label class="col-sm-4 col-form-label">Prodi</label>
    <div class="col-sm-8">
        <select name="prodi" class="form-select">
            <option value="">-- Pilih Prodi --</option>
            <?php
            $qprodi = mysqli_query($db, "SELECT * FROM prodi");
            while ($p = mysqli_fetch_assoc($qprodi)) {
                $selected = ($data_mhs['prodi'] == $p['id']) ? 'selected' : '';
                echo "<option value='{$p['id']}' $selected>{$p['nama_prodi']}</option>";
            }
            ?>
        </select>
    </div>
</div>


            <div class="row mb-3">
                <label class="col-sm-4 col-form-label">Jenis Kelamin</label>
                <div class="col-sm-8">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="jekel" value="L"
                        <?=($data_mhs['jekel']=='L')? 'checked':''?>>
                        <label class="form-check-label">
                            Laki-laki
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="jekel" value="P"
                        <?=($data_mhs['jekel']=='P')? 'checked':''?>>
                        <label class="form-check-label">
                            Perempuan
                        </label>
                    </div>
                </div>

            </div>

            <div class="row mb-3">

                <label class="col-sm-4 col-form-label">Hobi</label>
                <div class="col-sm-8">

                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="hobi[]" value="Membaca"
                        <?php if(in_array('Membaca',$hobies))echo 'checked'?>>
                        <label class="form-check-label">
                            Membaca
                        </label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="hobi[]" value="Olahraga"
                        <?php if(in_array('Olahraga',$hobies))echo 'checked'?>>
                        <label class="form-check-label">
                            Olahraga
                        </label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="hobi[]" value="Travelling"
                        <?php if(in_array('Travelling',$hobies))echo 'checked'?>>
                        <label class="form-check-label">
                            Travelling
                        </label>
                    </div>
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-4 col-form-label">Email</label>
                <div class="col-sm-8">
                    <input type="email" class="form-control" name="email" value="<?=$data_mhs['email']?>">
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-4 col-form-label">No Telp</label>
                <div class="col-sm-8">
                    <input type="number" class="form-control" name="notelp" value="<?=$data_mhs['no_telp']?>">
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-4 col-form-label">Alamat</label>
                <div class="col-sm-8">
                    <textarea name="alamat" class="form-control" rows="5"><?=$data_mhs['alamat']?></textarea>
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-4 col-form-label"></label>
                <div class="col-sm-8">

                    <input type="submit" name="submit" class="btn btn-primary">
                    <button type="reset" name="reset" class="btn btn-warning">Reset</button>
                </div>
            </div>
        </form>
    </div>
</div>
<?php
        break;
}
?>
