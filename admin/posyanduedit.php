<?php
$ambil = $koneksi->query("SELECT * FROM posyandu WHERE idposyandu='$_GET[id]'");
$pecah = $ambil->fetch_assoc();
?>
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Ubah Posyandu</h6>
            </div>
            <div class="card-body">
                <form method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Nama Posyandu</label>
                        <select class="form-control" name="judul" required>
                            <option value="">-- Pilih Posyandu --</option>
                            <option value="Posyandu Melati" <?= ($pecah['judul'] == "Posyandu Melati") ? "selected" : "" ?>>Posyandu Melati</option>
                            <option value="Teratai I" <?= ($pecah['judul'] == "Teratai I") ? "selected" : "" ?>>Teratai I</option>
                            <option value="Teratai II" <?= ($pecah['judul'] == "Teratai II") ? "selected" : "" ?>>Teratai II</option>
                            <option value="Posyandu Mawar" <?= ($pecah['judul'] == "Posyandu Mawar") ? "selected" : "" ?>>Posyandu Mawar</option>
                            <option value="Bunga Tanjung I" <?= ($pecah['judul'] == "Bunga Tanjung I") ? "selected" : "" ?>>Bunga Tanjung I</option>
                            <option value="Bunga Tanjung II" <?= ($pecah['judul'] == "Bunga Tanjung II") ? "selected" : "" ?>>Bunga Tanjung II</option>
                            <option value="Anggrek I" <?= ($pecah['judul'] == "Anggrek I") ? "selected" : "" ?>>Anggrek I</option>
                            <option value="Anggrek II" <?= ($pecah['judul'] == "Anggrek II") ? "selected" : "" ?>>Anggrek II</option>
                            <option value="Posyandu Asoka" <?= ($pecah['judul'] == "Posyandu Asoka") ? "selected" : "" ?>>Posyandu Asoka</option>
                            <option value="Posyandu Dahlia" <?= ($pecah['judul'] == "Posyandu Dahlia") ? "selected" : "" ?>>Posyandu Dahlia</option>
                            <option value="Posyandu Kamboja" <?= ($pecah['judul'] == "Posyandu Kamboja") ? "selected" : "" ?>>Posyandu Kamboja</option>
                            <option value="Posyandu Sehati" <?= ($pecah['judul'] == "Posyandu Sehati") ? "selected" : "" ?>>Posyandu Sehati</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Alamat</label>
                        <textarea class="form-control" name="alamat" id="alamat" rows="10" required><?= $pecah['alamat'] ?></textarea>

                    </div>
                    <div class="form-group">
                        <label>Jumlah Kader</label>
                        <input type="number" class="form-control" name="jumlah_kader" value="<?= $pecah['judul'] ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Keterangan</label>
                        <textarea class="form-control" name="deskripsi" id="deskripsi" rows="10" placeholder="Isi Keterangan Posyandu" required><?= $pecah['deskripsi'] ?></textarea>

                    </div>


                    <button class="btn btn-primary" name="simpan">Simpan</button>
                </form>

            </div>
        </div>
    </div>
</div>
<?php
if (isset($_POST['simpan'])) {
    $id = $_GET['id'];
    $judul = $_POST['judul'];
    $jumlah_kader = $_POST['jumlah_kader'];
    $alamat = $_POST['alamat'];
    $deskripsi = $_POST['deskripsi'];
    $koneksi->query("UPDATE posyandu SET judul='$judul', deskripsi='$deskripsi', jumlah_kader='$jumlah_kader', alamat='$alamat' WHERE idposyandu='$id'") or die(mysqli_error($koneksi));
    echo "<script>alert('Data Berhasil Di Simpan');</script>";
    echo "<script>location='index.php?halaman=posyandudaftar';</script>";
}
?>