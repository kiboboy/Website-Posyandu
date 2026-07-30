<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <a href="index.php?halaman=posyandutambah" class="btn btn-sm btn-primary shadow-sm float-right pull-right"><i class="fas fa-plus fa-sm text-white-50"></i> Tambah Posyandu</a>
    <a href="posyanducetak.php" class="btn btn-sm btn-primary shadow-sm float-right pull-right"><i class="fas fa-print fa-sm text-white-50"></i> Cetak Data Posyandu</a>
</div>
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Data posyandu</h6>
            </div>
            <div class="card-body">
                <table class="table table-bordered" id="table">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>No</th>
                            <th>Nama Posyandu</th>
                            <th>Alamat</th>
                            <th>Jumlah Kader</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $result = $koneksi->query("SELECT * FROM posyandu order by idposyandu desc");
                        while ($data = $result->fetch_array()) :
                        ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $data['judul']; ?></td>
                                <td><?= $data['alamat']; ?></td>
                                <td><?= $data['jumlah_kader']; ?></td>
                                <td><?= $data['deskripsi']; ?></td>
                                <td>
                                    <a class="btn btn-primary m-1" href="index.php?halaman=posyanduedit&id=<?php echo $data['idposyandu']; ?>">Edit</a>
                                    <a class="btn btn-danger m-1" onclick="return confirm('Apakah anda yakin ingin menghapus data ini ?')" href="index.php?halaman=posyanduhapus&id=<?php echo $data['idposyandu']; ?>">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>