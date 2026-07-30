<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Tambah Perkembangan Anak</h6>
            </div>
            <div class="card-body">
                <form method="post" enctype="multipart/form-data">
                    <input type="hidden" name="idanak" value="<?= $_GET['idanak']; ?>">
                    <div class="form-group">
                        <label>Berat Badan (kg)</label>
                        <input type="number" name="bb" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Tinggi Badan (cm)</label>
                        <input type="number" name="tb" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Jenis</label>
                        <input type="text" name="jenis" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Keterangan</label>
                        <textarea name="keterangan" class="form-control"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Posyandu</label>
                        <select name="idposyandu" class="form-control" required>
                            <?php
                            $query = $koneksi->query("SELECT * FROM posyandu ORDER BY judul ASC");
                            while ($posyandu = $query->fetch_assoc()) {
                                echo "<option value='{$posyandu['idposyandu']}'>{$posyandu['judul']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Usia (bulan)</label>
                        <input type="number" name="usia" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Foto</label>
                        <input type="file" name="foto" class="form-control">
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
    $bb = $_POST['bb'];
    $tb = $_POST['tb'];
    $jenis = $_POST['jenis'];
    $keterangan = $_POST['keterangan'];
    $idposyandu = $_POST['idposyandu'];
    $tanggal = $_POST['tanggal'];
    $usia = $_POST['usia'];

    $imt = $bb / pow(($tb / 100), 2);
    if ($imt < 12.4) {
        $status_gizi = "Sangat Kurus";
    } elseif ($imt >= 12.4 && $imt < 13.5) {
        $status_gizi = "Kurus";
    } elseif ($imt >= 13.5 && $imt < 19.8) {
        $status_gizi = "Normal";
    } elseif ($imt >= 19.8 && $imt < 23.6) {
        $status_gizi = "Gemuk";
    } else {
        $status_gizi = "Obesitas";
    }

    $foto = $_FILES['foto']['name'];
    $lokasi = $_FILES['foto']['tmp_name'];
    if (!empty($foto)) {
        move_uploaded_file($lokasi, "../foto/" . $foto);
    }

    $koneksi->query("INSERT INTO perkembangan (idanak, idposyandu, bb, tb, jenis, keterangan, tanggal, usia, status_gizi, foto) VALUES ('$idanak', '$idposyandu', '$bb', '$tb', '$jenis', '$keterangan', '$tanggal', '$usia', '$status_gizi', '$foto')") or die(mysqli_error($koneksi));

    echo "<script>alert('Data Berhasil Disimpan');</script>";
    echo "<script>location='index.php?halaman=perkembangandaftar&idanak=$idanak';</script>";
}
?>