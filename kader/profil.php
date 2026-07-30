<?php

$idkader = $_SESSION['pengguna']['idkader'];
$ambil = $koneksi->query("SELECT * FROM kader WHERE idkader='$idkader'");
$kader = $ambil->fetch_assoc();

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $alamat = $_POST['alamat'];
    $nohp = $_POST['nohp'];
    $password_lama = $kader['password'];
    $password_baru = $_POST['password'];

    // Jika password baru diisi, gunakan password baru, jika tidak, gunakan password lama
    $password_final = !empty($password_baru) ? $password_baru : $password_lama;

    $koneksi->query("UPDATE kader SET nama='$nama', username='$username', email='$email', alamat='$alamat', nohp='$nohp' ,password='$password_final' WHERE idkader='$idkader'")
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
                        <input type="text" name="nama" class="form-control" value="<?= $kader['nama']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" value="<?= $kader['username']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" value="<?= $kader['email']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Password (Kosongkan jika tidak diubah)</label>
                        <input type="password" name="password" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Alamat</label>
                        <textarea name="alamat" class="form-control" required><?= $kader['alamat']; ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>No HP</label>
                        <input type="text" name="nohp" class="form-control" value="<?= $kader['nohp']; ?>" required>
                    </div>
                    <button class="btn btn-primary" name="simpan">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>