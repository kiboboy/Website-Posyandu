<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Tambah Orangtua</h6>
            </div>
            <div class="card-body">
                <form method="post">
                    <div class="form-group">
                        <label>NIK</label>
                        <input type="number" name="nik" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Jenis Kelamin</label>
                        <select name="jeniskelamin" class="form-control" required>
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Alamat</label>
                        <textarea class="form-control" name="alamat" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>No HP</label>
                        <input type="text" name="nohp" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Posyandu</label>
                        <select name="posyandu" class="form-control" required>
                            <option value="">Pilih Posyandu</option>
                            <option value="Laki-Posyandu Melati">Posyandu Melati</option>
                            <option value="Posyandu Teratai I">Posyandu Teratai I</option>
                            <option value="Posyandu Teratai II">Posyandu Teratai II</option>
                            <option value="Posyandu Mawar">Posyandu Mawar</option>
                            <option value="Posyandu Tanjung I">Posyandu Tanjung I</option>
                            <option value="Posyandu Tanjung II">Posyandu Tanjung II</option>
                            <option value="Posyandu Anggrek I">Posyandu Anggrek I</option>
                            <option value="Posyandu Anggrek II">Posyandu Anggrek II</option>
                            <option value="Posyandu Asoka">Posyandu Asoka</option>
                            <option value="Posyandu Dahlia">Posyandu Dahlia</option>
                            <option value="Posyandu Kamboja">Posyandu Kamboja</option>
                            <option value="Posyandu Sehati">Posyandu Sehati</option>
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
    $password = ($_POST['password']);
    $alamat = $_POST['alamat'];
    $nohp = $_POST['nohp'];
    $posyandu = $_POST['posyandu'];
    $username = $_POST['username'];

    $koneksi->query("INSERT INTO orangtua (nik, nama,username, jeniskelamin, email, password, posyandu, alamat, nohp, status) 
                     VALUES ('$nik', '$nama','$username', '$jeniskelamin', '$email', '$password','$posyandu',   '$alamat', '$nohp', 'Aktif')")
        or die(mysqli_error($koneksi));

    echo "<script>alert('Data Berhasil Disimpan');</script>";
    echo "<script>location='index.php?halaman=orangtuadaftar';</script>";
}
?>