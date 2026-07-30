<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Tambah Anak</h6>
            </div>
            <div class="card-body">
                <form method="post">
                    <div class="form-group">
                        <label>NIK</label>
                        <input type="number" name="nik" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Nama Anak</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Tempat Lahir</label>
                        <input type="text" name="tempatlahir" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Lahir</label>
                        <input type="date" name="tanggallahir" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Jenis Kelamin</label>
                        <select name="jeniskelamin" class="form-control" required>
                            <option value="">--</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Orangtua</label>
                        <select name="idorangtua" class="form-control" required>
                            <option value="">-- Pilih Orangtua --</option>
                            <?php
                            $query = $koneksi->query("SELECT * FROM orangtua ORDER BY nama ASC");
                            while ($ortu = $query->fetch_assoc()) {
                                echo "<option value='{$ortu['idorangtua']}'>{$ortu['nama']} - {$ortu['nik']}</option>";
                            }
                            ?>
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
    $nama = $_POST['nama'];
    $nik = $_POST['nik'];
    $tempatlahir = $_POST['tempatlahir'];
    $tanggallahir = $_POST['tanggallahir'];
    $jeniskelamin = $_POST['jeniskelamin'];
    $idorangtua = $_POST['idorangtua'];

    $koneksi->query("INSERT INTO anak (nama,nik, tempatlahir, tanggallahir, jeniskelamin, idorangtua) 
                     VALUES ('$nama','$nik', '$tempatlahir', '$tanggallahir', '$jeniskelamin', '$idorangtua')")
        or die(mysqli_error($koneksi));

    echo "<script>alert('Data Berhasil Disimpan');</script>";
    echo "<script>location='index.php?halaman=anakdaftar';</script>";
}
?>