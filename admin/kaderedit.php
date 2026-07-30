<?php
$id = $_GET['id'];
$result = $koneksi->query("SELECT * FROM kader WHERE idkader='$id'");
$data = $result->fetch_assoc();
?>

<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Edit Akun Kader</h6>
            </div>
            <div class="card-body">
                <form method="post">
                    <input type="hidden" name="idkader" value="<?= $data['idkader']; ?>">

                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="nama" class="form-control" value="<?= $data['nama']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Jabatan</label>
                        <input type="text" name="jabatan" class="form-control" value="<?= $data['jabatan']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" value="<?= $data['username']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" value="<?= $data['email']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Password (Kosongkan jika tidak diubah)</label>
                        <input type="password" name="password" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Alamat</label>
                        <textarea name="alamat" class="form-control" required><?= $data['alamat']; ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>No HP</label>
                        <input type="text" name="nohp" class="form-control" value="<?= $data['nohp']; ?>" required>
                    </div>
                    <button class="btn btn-primary" name="update">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
if (isset($_POST['update'])) {
    $idkader = $_POST['idkader'];
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $alamat = $_POST['alamat'];
    $nohp = $_POST['nohp'];
    $jabatan = $_POST['jabatan'];

    $query = "UPDATE kader SET nama='$nama', username='$username', email='$email', alamat='$alamat', nohp='$nohp', jabatan='$jabatan'";

    if (!empty($_POST['password'])) {
        $password = ($_POST['password']);
        $query .= ", password='$password'";
    }

    $query .= " WHERE idkader='$idkader'";
    $koneksi->query($query) or die(mysqli_error($koneksi));

    echo "<script>alert('Data berhasil diperbarui');</script>";
    echo "<script>location='index.php?halaman=kaderdaftar';</script>";
}
?>