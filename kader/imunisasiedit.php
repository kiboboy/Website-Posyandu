<?php 
$ambil = $koneksi->query("SELECT * FROM imunisasi WHERE idimunisasi='$_GET[id]'");
$pecah = $ambil->fetch_assoc();
?>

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
                <h6 class="m-0 font-weight-bold text-primary">Edit Imunisasi</h6>
            </div>
            <div class="card-body">
                <form method="post">
                    <div class="form-group">
                        <label>Nama Anak</label>
                        <select class="form-control" name="idanak" required>
                            <option value="">Pilih Anak</option>
                            <?php foreach ($dataanak as $key => $value) : ?>
                                <option value="<?= $value["idanak"] ?>" <?= ($pecah["idanak"] == $value["idanak"]) ? "selected" : "" ?>>
                                    <?= $value["nama"] ?>
                                </option>
                            <?php endforeach ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Tanggal Imunisasi</label>
                        <input type="date" name="tanggalimunisasi" class="form-control" value="<?= $pecah["tanggalimunisasi"] ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Jenis Imunisasi</label>
                        <select name="jenisimunisasi" class="form-control" required>
                            <option value="">--</option>
                            <option value="BCG" <?= $pecah['jenisimunisasi'] == 'BCG' ? 'selected' : '' ?>>BCG</option>
                            <option value="CAMPAK" <?= $pecah['jenisimunisasi'] == 'CAMPAK' ? 'selected' : '' ?>>CAMPAK</option>
                            <option value="POLIO I" <?= $pecah['jenisimunisasi'] == 'POLIO I' ? 'selected' : '' ?>>POLIO I</option>
                            <option value="POLIO II" <?= $pecah['jenisimunisasi'] == 'POLIO II' ? 'selected' : '' ?>>POLIO II</option>
                            <option value="POLIO III" <?= $pecah['jenisimunisasi'] == 'POLIO III' ? 'selected' : '' ?>>POLIO III</option>
                            <option value="POLIO IV" <?= $pecah['jenisimunisasi'] == 'POLIO IV' ? 'selected' : '' ?>>POLIO IV</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control" required>
                            <option value="Belum" <?= $pecah['status'] == 'Belum' ? 'selected' : '' ?>>Belum</option>
                            <option value="Sudah" <?= $pecah['status'] == 'Sudah' ? 'selected' : '' ?>>Sudah</option>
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

    $query = "UPDATE imunisasi SET 
        idanak='$idanak', 
        tanggalimunisasi='$tanggalimunisasi', 
        jenisimunisasi='$jenisimunisasi', 
        status='$status' 
        WHERE idimunisasi='$_GET[id]'";

    $koneksi->query($query) or die(mysqli_error($koneksi));

    echo "<script>alert('Data Berhasil Diubah');</script>";
    echo "<script>location='index.php?halaman=imunisasidaftar';</script>";
}
?>
