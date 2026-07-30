<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <!-- <a href="index.php?halaman=orangtuatambah" class="btn btn-sm btn-primary shadow-sm float-right pull-right">
        <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Orangtua
    </a> -->
    <a href="orangtuacetak.php" target="_blank" class="btn btn-sm btn-primary shadow-sm float-right pull-right"><i class="fas fa-print fa-sm text-white-50"></i> Cetak Data Orangtua</a>
</div>
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Data Orangtua</h6>
            </div>
            <div class="card-body">

                <table class="table table-bordered table-responsive" id="table">
                    <thead class="bg-primary text-white text-center">
                        <tr>
                            <th>No</th>
                            <th>NIK</th>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Jenis Kelamin</th>
                            <th>Email</th>
                            <th>No HP</th>
                            <th>Posyandu</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $result = $koneksi->query("SELECT * FROM orangtua ORDER BY idorangtua DESC");
                        while ($data = $result->fetch_array()) :
                        ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $data['nik']; ?></td>
                                <td><?= $data['nama']; ?></td>
                                <td><?= $data['username']; ?></td>
                                <td><?= $data['jeniskelamin']; ?></td>
                                <td><?= $data['email']; ?></td>
                                <td><?= $data['nohp']; ?></td>
                                <td><?= $data['posyandu']; ?></td>
                                <td><?= $data['status']; ?></td>
                                <td>
                                    <a class="btn btn-primary m-1" href="index.php?halaman=orangtuaprofil&id=<?php echo $data['idorangtua']; ?>">Profil</a>
                                    <!-- <a class="btn btn-primary m-1" href="index.php?halaman=orangtuaedit&id=<?php echo $data['idorangtua']; ?>">Edit</a>
                                    <a class="btn btn-danger m-1" onclick="return confirm('Apakah anda yakin ingin menghapus data ini?')"
                                        href="index.php?halaman=orangtuahapus&id=<?php echo $data['idorangtua']; ?>">Hapus</a> -->
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>