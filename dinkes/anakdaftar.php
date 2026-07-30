
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Data Anak</h6>
            </div>
            <div class="card-body">
                <table class="table table-bordered" id="table">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>No</th>
                            <th>NIK</th>
                            <th>Nama Anak</th>
                            <th>Tempat Lahir</th>
                            <th>Tanggal Lahir</th>
                            <th>Jenis Kelamin</th>
                            <th>Nama Orangtua</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $result = $koneksi->query("SELECT anak.*, orangtua.nama AS nama_ortu FROM anak 
                                                  JOIN orangtua ON anak.idorangtua = orangtua.idorangtua 
                                                  ORDER BY anak.idanak DESC");
                        while ($data = $result->fetch_array()) :
                        ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $data['nik']; ?></td>
                                <td><?= $data['nama']; ?></td>
                                <td><?= $data['tempatlahir']; ?></td>
                                <td><?= $data['tanggallahir']; ?></td>
                                <td><?= $data['jeniskelamin']; ?></td>
                                <td><?= $data['nama_ortu']; ?></td>
                                <td>
                                    <a class="btn btn-success m-1" href="index.php?halaman=perkembangandaftar&idanak=<?php echo $data['idanak']; ?>">Lihat Perkembangan</a>
                        
                                </td>

                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>