<?php

// Ambil ID Anak dari URL
$id = $_GET['id'];

// Ambil data anak berdasarkan ID
$query = $koneksi->query("SELECT * FROM anak WHERE idanak = '$id'");
$data = $query->fetch_assoc();

// Jika data tidak ditemukan
if (!$data) {
    echo "<script>alert('Data tidak ditemukan');</script>";
    echo "<script>location='index.php?halaman=anakdaftar';</script>";
    exit;
}
?>

<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Edit Anak</h6>
            </div>
            <div class="card-body">
                <form method="post">
                    <div class="form-group">
                        <label>NIK</label>
                        <input type="number" name="nik" class="form-control" value="<?= $data['nik']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Nama Anak</label>
                        <input type="text" name="nama" class="form-control" value="<?= $data['nama']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Tempat Lahir</label>
                        <input type="text" name="tempatlahir" class="form-control" value="<?= $data['tempatlahir']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Lahir</label>
                        <input type="date" name="tanggallahir" class="form-control" value="<?= $data['tanggallahir']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Jenis Kelamin</label>
                        <select name="jeniskelamin" class="form-control" required>
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="Laki-laki" <?= ($data['jeniskelamin'] == "Laki-laki") ? "selected" : "" ?>>Laki-laki</option>
                            <option value="Perempuan" <?= ($data['jeniskelamin'] == "Perempuan") ? "selected" : "" ?>>Perempuan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Orangtua</label>
                        <select name="idorangtua" class="form-control" required>
                            <option value="">-- Pilih Orangtua --</option>
                            <?php
                            $queryOrtu = $koneksi->query("SELECT * FROM orangtua ORDER BY nama ASC");
                            while ($ortu = $queryOrtu->fetch_assoc()) {
                                $selected = ($data['idorangtua'] == $ortu['idorangtua']) ? "selected" : "";
                                echo "<option value='{$ortu['idorangtua']}' $selected>{$ortu['nama']} - {$ortu['nik']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <button class="btn btn-primary" name="update">Update</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $nik = $_POST['nik'];
    $tempatlahir = $_POST['tempatlahir'];
    $tanggallahir = $_POST['tanggallahir'];
    $jeniskelamin = $_POST['jeniskelamin'];
    $idorangtua = $_POST['idorangtua'];

    // Update data anak di database
    $koneksi->query("UPDATE anak SET 
                     nama = '$nama', 
                     nik = '$nik', 
                     tempatlahir = '$tempatlahir', 
                     tanggallahir = '$tanggallahir', 
                     jeniskelamin = '$jeniskelamin', 
                     idorangtua = '$idorangtua' 
                     WHERE idanak = '$id'") or die(mysqli_error($koneksi));

    echo "<script>alert('Data Berhasil Diperbarui');</script>";
    echo "<script>location='index.php?halaman=anakdaftar';</script>";
}
?>