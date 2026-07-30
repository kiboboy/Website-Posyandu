<?php
$dataposyandu = array();
$ambil = $koneksi->query("SELECT * FROM posyandu");
while ($tiap = $ambil->fetch_assoc()) {
    $dataposyandu[] = $tiap;
}
?>
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Tambah Jadwal</h6>
            </div>
            <div class="card-body">
                <form method="post">
                    <div class="form-group">
                        <label>Nama Posyandu</label>
                        <select class="form-control" name="idposyandu">
                            <option value="">Pilih Posyandu</option>
                            <?php foreach ($dataposyandu as $key => $value) : ?>

                                <option value="<?php echo $value["idposyandu"] ?>"><?php echo $value["judul"] ?></option>

                            <?php endforeach ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tanggal </label>
                        <input type="date" name="tanggal" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Jam Mulai </label>
                        <input type="time" name="jammulai" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Jam Selesai </label>
                        <input type="time" name="jamselesai" class="form-control" required>
                    </div>

                    <button class="btn btn-primary" name="simpan">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
if (isset($_POST['simpan'])) {
    $idposyandu = $_POST['idposyandu'];
    $tanggal = $_POST['tanggal'];
    $jammulai = $_POST['jammulai'];
    $jamselesai = $_POST['jamselesai'];

    $koneksi->query("INSERT INTO jadwal (idposyandu, tanggal, jammulai, jamselesai) 
                     VALUES ('$idposyandu', '$tanggal', '$jammulai', '$jamselesai')")
        or die(mysqli_error($koneksi));

    echo "<script>alert('Data Berhasil Disimpan');</script>";
    echo "<script>location='index.php?halaman=jadwaldaftar';</script>";
}
?>