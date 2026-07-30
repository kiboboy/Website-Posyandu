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
                        <label>Posyandu</label>
                        <select name="posyandu" class="form-control" required>
                            <option value="">Pilih Posyandu</option>
                            <option value="Posyandu Melati"<?= $pecah['posyandu'] == 'Posyandu Melati' ? 'selected' : '' ?>>Posyandu Melati</option>
                            <option value="Posyandu Teratai I"<?= $pecah['posyandu'] == 'Posyandu Teratai I' ? 'selected' : '' ?>>Posyandu Teratai I</option>
                            <option value="Posyandu Teratai II"<?= $pecah['posyandu'] == 'Posyandu Teratai II' ? 'selected' : '' ?>>Posyandu Teratai II</option>
                            <option value="Posyandu Mawar"<?= $pecah['posyandu'] == 'Posyandu Mawar' ? 'selected' : '' ?>>Posyandu Mawar</option>
                            <option value="Posyandu Tanjung I"<?= $pecah['posyandu'] == 'Posyandu Tanjung I' ? 'selected' : '' ?>>Posyandu Tanjung I</option>
                            <option value="Posyandu Tanjung II"<?= $pecah['posyandu'] == 'Posyandu Tanjung II' ? 'selected' : '' ?>>Posyandu Tanjung II</option>
                            <option value="Posyandu Anggrek I"<?= $pecah['posyandu'] == 'Posyandu Anggrek I' ? 'selected' : '' ?>>Posyandu Anggrek I</option>
                            <option value="Posyandu Anggrek II"<?= $pecah['posyandu'] == 'Posyandu Anggrek II' ? 'selected' : '' ?>>Posyandu Anggrek II</option>
                            <option value="Posyandu Asoka"<?= $pecah['posyandu'] == 'Posyandu Asoka' ? 'selected' : '' ?>>Posyandu Asoka</option>
                            <option value="Posyandu Dahlia"<?= $pecah['posyandu'] == 'Posyandu Dahlia' ? 'selected' : '' ?>>Posyandu Dahlia</option>
                            <option value="Posyandu Kamboja"<?= $pecah['posyandu'] == 'Posyandu Kamboja' ? 'selected' : '' ?>>Posyandu Kamboja</option>
                            <option value="Posyandu Sehati"<?= $pecah['posyandu'] == 'Posyandu Sehati' ? 'selected' : '' ?>>Posyandu Sehati</option>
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
    $posyandu = $_POST['posyandu'];
    $username = $_POST['username'];

    if (!empty($_POST['password'])) {
        $password = $_POST['password'];
        $query = "UPDATE orangtua SET nik='$nik',username='$username', nama='$nama', jeniskelamin='$jeniskelamin', email='$email', password='$password', alamat='$alamat', nohp='$nohp',posyandu='$posyandu', status='$status'  WHERE idorangtua='$_GET[id]'";
    } else {
        $query = "UPDATE orangtua SET nik='$nik',username='$username', nama='$nama', jeniskelamin='$jeniskelamin', email='$email', alamat='$alamat', nohp='$nohp' , posyandu='$posyandu', status='$status'WHERE idorangtua='$_GET[id]'";
    }

    $koneksi->query($query) or die(mysqli_error($koneksi));

    echo "<script>alert('Data Berhasil Diubah');</script>";
    echo "<script>location='index.php?halaman=orangtuadaftar';</script>";
}
?>