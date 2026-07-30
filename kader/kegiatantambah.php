<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Tambah Kegiatan</h6>
            </div>
            <div class="card-body">
                <form method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Judul</label>
                        <input type="text" class="form-control" name="judul">
                    </div>

                    <div class="form-group">
                        <label>Isi</label>
                        <textarea class="form-control" name="isi" id="deskripsi" rows="10"></textarea>
                        <script>
                            CKEDITOR.replace('deskripsi');
                        </script>
                    </div>
                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="date" class="form-control" name="tanggal">
                    </div>
                    <div class="form-group">
                        <label>Foto </label>
                        <div class="letak-input" style="margin-bottom: 10px;">
                            <input type="file" class="form-control" name="foto">
                        </div>
                    </div>

                    <button class="btn btn-primary" name="simpan"><i class="glyphicon glyphicon-saved"></i>Simpan</a></button>

                </form>
            </div>
        </div>
    </div>
</div>

<?php
if (isset($_POST['simpan'])) {
    $namafoto = $_FILES['foto']['name'];
    $lokasifoto = $_FILES['foto']['tmp_name'];
    move_uploaded_file($lokasifoto, "../foto/" . $namafoto);
    $koneksi->query("INSERT INTO kegiatan
		(judul,tanggal,isi,foto)
		VALUES('$_POST[judul]','$_POST[tanggal]','$_POST[isi]','$namafoto')") or die(mysqli_error($koneksi));
    echo "<script>alert('Data Berhasil Di Simpan');</script>";
    echo "<script>location='index.php?halaman=kegiatandaftar';</script>";
}
?>