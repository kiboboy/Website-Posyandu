<?php
$idanak = $_GET['idanak'];
$query_anak = $koneksi->query("SELECT nama FROM anak WHERE idanak = '$idanak'");
$data_anak = $query_anak->fetch_assoc();
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <a href="index.php?halaman=perkembangantambah&idanak=<?php echo $idanak; ?>" class="btn btn-sm btn-primary shadow-sm float-right pull-right">
        <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Perkembangan
    </a>
</div>

<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 text-center">
                <h6 class="m-0 font-weight-bold text-primary">Data Perkembangan Anak</h6>
                <p class="text-dark font-weight-bold">Nama Anak: <?= $data_anak['nama']; ?></p>
            </div>
            <div class="card-body">
                <table class="table table-bordered text-center"> <!-- Menengahkan teks di tabel -->
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>No</th>
                            <th>BB (kg)</th>
                            <th>TB (cm)</th>
                            <th>Jenis</th>
                            <th>Keterangan</th>
                            <th>Posyandu</th>
                            <th>Tanggal</th>
                            <th>Usia (bulan)</th>
                            <th>Status Gizi</th>
                            <th>Foto</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $result = $koneksi->query("SELECT perkembangan.*, posyandu.judul AS nama_posyandu 
                                                   FROM perkembangan 
                                                   JOIN posyandu ON perkembangan.idposyandu = posyandu.idposyandu 
                                                   WHERE perkembangan.idanak='$idanak' 
                                                   ORDER BY perkembangan.idperkembangan DESC");
                        while ($data = $result->fetch_array()) :
                        ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $data['bb']; ?></td>
                                <td><?= $data['tb']; ?></td>
                                <td><?= $data['jenis']; ?></td>
                                <td><?= $data['keterangan']; ?></td>
                                <td><?= $data['nama_posyandu']; ?></td>
                                <td><?= $data['tanggal']; ?></td>
                                <td><?= $data['usia']; ?></td>
                                <td><?= $data['status_gizi']; ?></td>
                                <td><img src="../foto/<?= $data['foto']; ?>" width="50"></td>
                                <td>
                                    <a class="btn btn-primary m-1" href="index.php?halaman=perkembanganedit&id=<?php echo $data['idperkembangan']; ?>">Edit</a>
                                    <a class="btn btn-danger m-1" onclick="return confirm('Yakin ingin menghapus?')"
                                        href="index.php?halaman=perkembanganhapus&id=<?php echo $data['idperkembangan']; ?>">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>