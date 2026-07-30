<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <a href="index.php?halaman=imunisasitambah" class="btn btn-sm btn-primary shadow-sm float-right pull-right">
        <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Imunisasi
    </a>
    <a href="imunisasicetak.php" class="btn btn-sm btn-primary shadow-sm float-right pull-right"><i class="fas fa-print fa-sm text-white-50"></i> Cetak Data Imunisasi</a>
</div>

<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Data Imunisasi</h6>
            </div>
            <div class="card-body">
                <table class="table table-bordered" id="table">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>No</th>
                            <th>Nama Anak</th>
                            <th>Tanggal Imunisasi</th>
                            <th>Jenis Imunisasi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $result = $koneksi->query("SELECT * FROM imunisasi LEFT JOIN anak ON imunisasi.idanak=anak.idanak ORDER BY idimunisasi DESC");
                        while ($data = $result->fetch_array()) :
                        ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $data['nama']; ?></td>
                                <td><?= tanggal($data['tanggalimunisasi']); ?></td>
                                <td><?= $data['jenisimunisasi']; ?></td>
                                <td><?= $data['status']; ?></td>
                                <td>
                                    <a class="btn btn-primary m-1" href="index.php?halaman=imunisasiedit&id=<?php echo $data['idimunisasi']; ?>">Edit</a>
                                    <a class="btn btn-danger m-1" onclick="return confirm('Apakah anda yakin ingin menghapus data ini?')"
                                        href="index.php?halaman=imunisasihapus&id=<?php echo $data['idimunisasi']; ?>">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>