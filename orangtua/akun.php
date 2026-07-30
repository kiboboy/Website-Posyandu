<?php include 'header.php'; ?>
<?php
if (!isset($_SESSION["pengguna"])) {
    echo "<script> alert('Harap login terlebih dahulu');</script>";
    echo "<script> location ='../login.php';</script>";
}
?>
<?php
$id = $_SESSION["pengguna"]['idorangtua'];
$ambil = $koneksi->query("SELECT *FROM orangtua WHERE idorangtua='$id'");
$pecah = $ambil->fetch_assoc(); ?>
<section class="hero-wrap hero-wrap-2" style="background-image: url('../foto/Ilustrasi_Posyandu_Siklus_Hidup.png');" data-stellar-background-ratio="0.5">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-end justify-content-center">
            <div class="col-md-9 ftco-animate mb-5 text-center">
                <p class="breadcrumbs mb-0"><span class="mr-2"><a>Home <i class="fa fa-chevron-right"></i></a></span><span>Profil </span></p>
                <h2 class="mb-0 bread">Profil</h2>
            </div>
        </div>
    </div>
</section>
<section id="home-section" class="hero">
    <form method="post" enctype="multipart/form-data">
        <div class="container mt-4">
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="number" name="username" class="form-control" value="<?= $pecah['username'] ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label>NIK</label>
                        <input type="number" name="nik" class="form-control" value="<?= $pecah['nik'] ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="nama" class="form-control" value="<?= $pecah['nama'] ?>" required>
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
                    <button class="btn btn-primary float-right pull-right" name="ubah"><i class="glyphicon glyphicon-saved"></i>Simpan</a></button>
                </div>
            </div>
        </div>
    </form>
</section>
<br><br>
<?php
if (isset($_POST['ubah'])) {
    $nik = $_POST['nik'];
    $username = $_POST['username'];
    $nama = $_POST['nama'];
    $jeniskelamin = $_POST['jeniskelamin'];
    $email = $_POST['email'];
    $alamat = $_POST['alamat'];
    $nohp = $_POST['nohp'];

    if (!empty($_POST['password'])) {
        $password = $_POST['password'];
        $query = "UPDATE orangtua SET nik='$nik',username='$username', nama='$nama', jeniskelamin='$jeniskelamin', email='$email', password='$password', alamat='$alamat', nohp='$nohp' WHERE idorangtua='$_GET[id]'";
    } else {
        $query = "UPDATE orangtua SET nik='$nik',username='$username', nama='$nama', jeniskelamin='$jeniskelamin', email='$email', alamat='$alamat', nohp='$nohp' WHERE idorangtua='$_GET[id]'";
    }
    echo "<script>alert('Profil Berhasil Di Ubah');</script>";
    echo "<script>location='akun.php';</script>";
}
include 'footer.php';
?>