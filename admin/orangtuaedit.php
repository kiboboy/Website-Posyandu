<?php
$ambil = $koneksi->query("SELECT * FROM orangtua WHERE idorangtua='$_GET[id]'");
$pecah = $ambil->fetch_assoc();
?>

<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Edit Orangtua</h6>
            </div>
            <div class="card-body">
                <form method="post">
                    <div class="form-group">
                        <label>NIK</label>
                        <input type="number" name="nik" class="form-control" value="<?= $pecah['nik'] ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="nama" class="form-control" value="<?= $pecah['nama'] ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" value="<?= $pecah['username'] ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Jenis Kelamin</label>
                        <select name="jeniskelamin" class="form-control" required>
                            <option value="">--</option>
                            <option value="Laki-laki" <?= $pecah['jeniskelamin'] == 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                            <option value="Perempuan" <?= $pecah['jeniskelamin'] == 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" value="<?= $pecah['email'] ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Password (Kosongkan jika tidak ingin mengubah)</label>
                        <input type="password" name="password" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Alamat</label>
                        <textarea class="form-control" name="alamat" required><?= $pecah['alamat'] ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>No HP</label>
                        <input type="text" name="nohp" class="form-control" value="<?= $pecah['nohp'] ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control" required>
                            <option value="">--</option>
                            <option value="Aktif" <?= $pecah['status'] == 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                            <option value="Tidak Aktif" <?= $pecah['status'] == 'Tidak Aktif' ? 'selected' : '' ?>>Tidak Aktif</option>
                        </select>
                    </div>
                    <button class="btn btn-primary" name="simpan">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
if (isset($_POST['simpan'])) {
    $nik = $_POST['nik'];
    $nama = $_POST['nama'];
    $jeniskelamin = $_POST['jeniskelamin'];
    $email = $_POST['email'];
    $alamat = $_POST['alamat'];
    $nohp = $_POST['nohp'];
    $status = $_POST['status'];
    $username = $_POST['username'];

    if (!empty($_POST['password'])) {
        $password = $_POST['password'];
        $query = "UPDATE orangtua SET nik='$nik',username='$username', nama='$nama', jeniskelamin='$jeniskelamin', email='$email', password='$password', alamat='$alamat', nohp='$nohp', status='$status'  WHERE idorangtua='$_GET[id]'";
    } else {
        $query = "UPDATE orangtua SET nik='$nik',username='$username', nama='$nama', jeniskelamin='$jeniskelamin', email='$email', alamat='$alamat', nohp='$nohp' , status='$status'WHERE idorangtua='$_GET[id]'";
    }

    $koneksi->query($query) or die(mysqli_error($koneksi));

    echo "<script>alert('Data Berhasil Diubah');</script>";
    echo "<script>location='index.php?halaman=orangtuadaftar';</script>";
}
?>