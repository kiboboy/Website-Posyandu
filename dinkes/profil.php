<?php

$iddinkes = $_SESSION['pengguna']['iddinkes'];
$ambil = $koneksi->query("SELECT * FROM dinkes WHERE iddinkes='$iddinkes'");
$dinkes = $ambil->fetch_assoc();

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $alamat = $_POST['alamat'];
    $nohp = $_POST['nohp'];
    $password_lama = $dinkes['password'];
    $password_baru = $_POST['password'];

    // Jika password baru diisi, gunakan password baru, jika tidak, gunakan password lama
    $password_final = !empty($password_baru) ? $password_baru : $password_lama;

    $koneksi->query("UPDATE dinkes SET nama='$nama', username='$username', email='$email', alamat='$alamat', nohp='$nohp' ,password='$password_final' WHERE iddinkes='$iddinkes'")
        or die(mysqli_error($koneksi));



    echo "<script>alert('Profil berhasil diperbarui');</script>";
    echo "<script>location='index.php?halaman=profil';</script>";
}
?>

<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Edit Profil</h6>
            </div>
            <div class="card-body">
                <form method="post">
                    <div class="form-group">

                        <label>Nama</label>
                        <input type="text" name="nama" class="form-control" value="<?= $dinkes['nama']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" value="<?= $dinkes['username']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" value="<?= $dinkes['email']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Password (Kosongkan jika tidak diubah)</label>
                        <input type="password" name="password" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Alamat</label>
                        <textarea name="alamat" class="form-control" required><?= $dinkes['alamat']; ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>No HP</label>
                        <input type="text" name="nohp" class="form-control" value="<?= $dinkes['nohp']; ?>" required>
                    </div>
                    <button class="btn btn-primary" name="simpan">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>