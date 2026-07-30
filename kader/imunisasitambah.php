<?php
$dataanak = array();
$ambil = $koneksi->query("SELECT * FROM anak");
while ($tiap = $ambil->fetch_assoc()) {
	$dataanak[] = $tiap;
}
?>
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Tambah Imunisasi</h6>
            </div>
            <div class="card-body">
                <form method="post">
                    <div class="form-group">
						<label>Nama Anak</label>
						<select class="form-control" name="idanak">
							<option value="">Pilih Anak</option>
							<?php foreach ($dataanak as $key => $value) : ?>

								<option value="<?php echo $value["idanak"] ?>"><?php echo $value["nama"] ?></option>

							<?php endforeach ?>
						</select>
					</div>
                    <div class="form-group">
                        <label>Tanggal Imunisasi</label>
                        <input type="date" name="tanggalimunisasi" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Jenis Imunisasi</label>
                        <select name="jenisimunisasi" class="form-control" required>
                            <option value="">--</option>
                            <option value="BCG">BCG</option>
                            <option value="CAMPAK">CAMPAK</option>
                            <option value="POLIO I">POLIO I</option>
                            <option value="POLIO II">POLIO II</option>
                            <option value="POLIO IIII">POLIO III</option>
                            <option value="POLIO IV">POLIO IV</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control" required>
                            <option value="Belum">Belum</option>
                            <option value="Sudah">Sudah</option>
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
    $idanak = $_POST['idanak'];
    $tanggalimunisasi = $_POST['tanggalimunisasi'];
    $jenisimunisasi = $_POST['jenisimunisasi'];
    $status = $_POST['status'];

    $koneksi->query("INSERT INTO imunisasi (idanak, tanggalimunisasi, jenisimunisasi, status) 
                     VALUES ('$idanak', '$tanggalimunisasi', '$jenisimunisasi', '$status')")
        or die(mysqli_error($koneksi));

    echo "<script>alert('Data Berhasil Disimpan');</script>";
    echo "<script>location='index.php?halaman=imunisasidaftar';</script>";
}
?>