<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <a href="index.php?halaman=kegiatantambah" class="btn btn-sm btn-primary shadow-sm float-right pull-right"><i class="fas fa-plus fa-sm text-white-50"></i> Tambah kegiatan</a>
</div>
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Data Kegiatan</h6>
            </div>
            <div class="card-body">
                <table class="table table-bordered text-center" id="table">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>No</th>
                            <th>Judul</th>
                            <th>Isi</th>
                            <th>Tanggal</th>
                            <th>Foto</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $result = $koneksi->query("SELECT * FROM kegiatan order by tanggal desc, idkegiatan desc");
                        while ($data = $result->fetch_array()) :
                        ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $data['judul'] ?></td>
                                <td><?= $data['isi'] ?></td>
                                <td><?= strftime('%A, %d %B %Y', strtotime($data['tanggal'])) ?></td>
                                <td><img src="../foto/<?= $data['foto'] ?>" width="150px" style="border-radius:10px"></td>
                                <td>
                                    <a class="btn btn-primary m-1" href="index.php?halaman=kegiatanedit&id=<?php echo $data['idkegiatan']; ?>">Edit</a>
                                    <a class="btn btn-danger m-1" onclick="return confirm('Apakah anda yakin ingin menghapus data ini ?')" href="index.php?halaman=kegiatanhapus&id=<?php echo $data['idkegiatan']; ?>">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>