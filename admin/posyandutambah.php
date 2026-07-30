<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Tambah Posyandu</h6>
            </div>
            <div class="card-body">
                <form method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Nama Posyandu</label>
                        <select class="form-control" name="judul" required>
                            <option value="">-- Pilih Posyandu --</option>
                            <option value="Posyandu Melati">Posyandu Melati</option>
                            <option value="Teratai I">Teratai I</option>
                            <option value="Teratai II">Teratai II</option>
                            <option value="Posyandu Mawar">Posyandu Mawar</option>
                            <option value="Bunga Tanjung I">Bunga Tanjung I</option>
                            <option value="Bunga Tanjung II">Bunga Tanjung II</option>
                            <option value="Anggrek I">Anggrek I</option>
                            <option value="Anggrek II">Anggrek II</option>
                            <option value="Posyandu Asoka">Posyandu Asoka</option>
                            <option value="Posyandu Dahlia">Posyandu Dahlia</option>
                            <option value="Posyandu Kamboja">Posyandu Kamboja</option>
                            <option value="Posyandu Sehati">Posyandu Sehati</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Alamat</label>
                        <textarea class="form-control" name="alamat" id="alamat" rows="10"></textarea>

                    </div>
                    <div class="form-group">
                        <label>Jumlah Kader</label>
                        <input type="number" class="form-control" name="jumlah_kader">
                    </div>

                    <div class="form-group">
                        <label>Keterangan</label>
                        <textarea class="form-control" name="deskripsi" id="deskripsi" placeholder="Isi Keterangan Posyandu" rows="10"></textarea>

                    </div>



                    <button class="btn btn-primary" name="simpan"><i class="glyphicon glyphicon-saved"></i>Simpan</a></button>

                </form>
            </div>
        </div>
    </div>
</div>

<?php
if (isset($_POST['simpan'])) {
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $alamat = $_POST['alamat'];
    $jumlah_kader = $_POST['jumlah_kader'];

    $koneksi->query("INSERT INTO posyandu (judul, deskripsi,alamat,jumlah_kader) VALUES ('$judul', '$deskripsi', '$alamat', '$jumlah_kader')") or die(mysqli_error($koneksi));

    echo "<script>alert('Data Berhasil Di Simpan');</script>";
    echo "<script>location='index.php?halaman=posyandudaftar';</script>";
}
?>