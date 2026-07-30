
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Data Perkembangan Anak</h6>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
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
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $idanak = $_GET['idanak'];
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
                              
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>