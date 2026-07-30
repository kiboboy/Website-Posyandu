<?php

$idadmin = $_SESSION['pengguna']['idadmin'];
$ambil = $koneksi->query("SELECT * FROM admin WHERE idadmin='$idadmin'");
$admin = $ambil->fetch_assoc();

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password_lama = $admin['password'];
    $password_baru = $_POST['password'];

    // Jika password baru diisi, gunakan password baru, jika tidak, gunakan password lama
    $password_final = !empty($password_baru) ? $password_baru : $password_lama;

    $koneksi->query("UPDATE admin SET nama='$nama', email='$email', password='$password_final' WHERE idadmin='$idadmin'")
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
                        <input type="text" name="nama" class="form-control" value="<?= $admin['nama'] ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" value="<?= $admin['email'] ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Password Baru (Kosongkan jika tidak ingin mengubah)</label>
                        <input type="password" name="password" class="form-control">
                    </div>
                    <button class="btn btn-primary" name="simpan">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>