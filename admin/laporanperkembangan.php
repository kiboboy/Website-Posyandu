<?php
include('../koneksi.php');

// Ambil daftar posyandu untuk dropdown filter
$dataposyandu = array();
$ambilposyandu = $koneksi->query("SELECT * FROM posyandu");
while ($tiap = $ambilposyandu->fetch_assoc()) {
    $dataposyandu[] = $tiap;
}

// Inisialisasi variabel filter
$tanggal = isset($_POST['tanggal']) ? $_POST['tanggal'] : "";
$idposyandu = isset($_POST['idposyandu']) ? $_POST['idposyandu'] : "";

// Query dengan filter
$query = "SELECT perkembangan.*, anak.nama, posyandu.judul 
          FROM perkembangan 
          INNER JOIN anak ON perkembangan.idanak = anak.idanak 
          INNER JOIN posyandu ON perkembangan.idposyandu = posyandu.idposyandu 
          WHERE 1 ";

if (!empty($tanggal)) {
    $query .= " AND perkembangan.tanggal = '$tanggal' ";
}
if (!empty($idposyandu)) {
    $query .= " AND perkembangan.idposyandu = '$idposyandu' ";
}

$query .= " ORDER BY perkembangan.tanggal ASC";

$ambil = $koneksi->query($query);
?>

<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Data Laporan Perkembangan Anak</h6>
            </div>
            <div class="card-body">
                <form method="post">
                    <div class="row mt-3 mb-3">
                        <!-- Filter Tanggal -->
                        <div class="col-md-3">
                            <div class="form-group mb-3">
                                <label class="mb-2">Pilih Tanggal</label>
                                <input type="date" class="form-control" name="tanggal" value="<?= $tanggal ?>">
                            </div>
                        </div>
                        <!-- Filter Posyandu -->
                        <div class="col-md-3">
                            <div class="form-group mb-3">
                                <label class="mb-2">Pilih Posyandu</label>
                                <select class="form-control" name="idposyandu">
                                    <option value="">Semua Posyandu</option>
                                    <?php foreach ($dataposyandu as $posyandu) : ?>
                                        <option value="<?= $posyandu['idposyandu'] ?>" <?= ($idposyandu == $posyandu['idposyandu']) ? 'selected' : '' ?>>
                                            <?= $posyandu['judul'] ?>
                                        </option>
                                    <?php endforeach ?>
                                </select>
                            </div>
                        </div>
                        <!-- Tombol Filter -->
                        <div class="col-md-3">
                            <div class="form-group mb-3">
                                <button type="submit" name="submit" class="btn btn-primary text-white" style="margin-top:30px">Cari</button>
                                <a target="_blank" href="laporanperkembangancetak.php?tanggal=<?= $tanggal ?>&idposyandu=<?= $idposyandu ?>" class="btn btn-success text-white" style="margin-top:30px">Cetak</a>
                            </div>
                        </div>
                    </div>
                </form>

                <table class="table table-bordered" id="table">
                    <thead class="bg-primary text-white text-center">
                        <tr>
                            <th>No</th>
                            <th>Nama Anak</th>
                            <th>BB (kg)</th>
                            <th>TB (cm)</th>
                            <th>Jenis</th>
                            <th>Nama Posyandu</th>
                            <th>Keterangan</th>
                            <th>Tanggal</th>
                            <th>Usia</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $nomor = 1;
                        while ($pecah = $ambil->fetch_assoc()) { ?>
                            <tr>
                                <td class="text-center"><?= $nomor; ?></td>
                                <td><?= $pecah['nama']; ?></td>
                                <td class="text-center"><?= $pecah['bb']; ?></td>
                                <td class="text-center"><?= $pecah['tb']; ?></td>
                                <td><?= $pecah['jenis']; ?></td>
                                <td><?= $pecah['judul']; ?></td>
                                <td><?= $pecah['keterangan']; ?></td>
                                <td class="text-center"><?= date('d-m-Y', strtotime($pecah['tanggal'])); ?></td>
                                <td class="text-center"><?= $pecah['usia']; ?> tahun</td>
                            </tr>
                            <?php $nomor++; ?>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>