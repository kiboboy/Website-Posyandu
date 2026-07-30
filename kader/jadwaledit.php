<?php
// Ambil ID jadwal dari URL
$idjadwal = $_GET['id'];

// Ambil data jadwal berdasarkan ID
$ambil = $koneksi->query("SELECT * FROM jadwal WHERE idjadwal='$idjadwal'");
$datajadwal = $ambil->fetch_assoc();

// Ambil data posyandu
$dataposyandu = array();
$ambilposyandu = $koneksi->query("SELECT * FROM posyandu");
while ($tiap = $ambilposyandu->fetch_assoc()) {
    $dataposyandu[] = $tiap;
}
?>

<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Edit Jadwal</h6>
            </div>
            <div class="card-body">
                <form method="post">
                    <div class="form-group">
                        <label>Nama Posyandu</label>
                        <select class="form-control" name="idposyandu">
                            <?php foreach ($dataposyandu as $value) : ?>
                                <option value="<?php echo $value['idposyandu']; ?>" <?php if ($datajadwal['idposyandu'] == $value['idposyandu']) echo "selected"; ?>>
                                    <?php echo $value['judul']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" value="<?php echo $datajadwal['tanggal']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Jam Mulai</label>
                        <input type="time" name="jammulai" class="form-control" value="<?php echo $datajadwal['jammulai']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Jam Selesai</label>
                        <input type="time" name="jamselesai" class="form-control" value="<?php echo $datajadwal['jamselesai']; ?>" required>
                    </div>
                    <button class="btn btn-primary" name="update">Update</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
if (isset($_POST['update'])) {
    $idposyandu = $_POST['idposyandu'];
    $tanggal = $_POST['tanggal'];
    $jammulai = $_POST['jammulai'];
    $jamselesai = $_POST['jamselesai'];

    $koneksi->query("UPDATE jadwal SET idposyandu='$idposyandu', tanggal='$tanggal', jammulai='$jammulai', jamselesai='$jamselesai' WHERE idjadwal='$idjadwal'")
        or die(mysqli_error($koneksi));

    echo "<script>alert('Data Berhasil Diperbarui');</script>";
    echo "<script>location='index.php?halaman=jadwaldaftar';</script>";
}
?>