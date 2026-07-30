<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <a href="index.php?halaman=jadwaltambah" class="btn btn-sm btn-primary shadow-sm float-right pull-right"><i class="fas fa-plus fa-sm text-white-50"></i> Tambah jadwal</a>
</div>
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Data Jadwal Posyandu</h6>
            </div>
            <div class="card-body">
                <table class="table table-bordered" id="table">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Posyandu</th>
                            <th>Jam Mulai</th>
                            <th>Jam Selesai</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $result = $koneksi->query("SELECT * FROM jadwal LEFT JOIN posyandu ON jadwal.idposyandu = posyandu.idposyandu order by tanggal desc, idjadwal desc");
                        while ($data = $result->fetch_array()) :
                        ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= strftime('%A, %d %B %Y', strtotime($data['tanggal'])) ?></td>
                                <td><?= $data['judul'] ?></td>
                                <td><?= $data['jammulai'] ?></td>
                                <td><?= $data['jamselesai'] ?></td>
                                <td>
                                    <a class="btn btn-primary m-1" href="index.php?halaman=jadwaledit&id=<?php echo $data['idjadwal']; ?>">Edit</a>
                                    <a class="btn btn-danger m-1" onclick="return confirm('Apakah anda yakin ingin menghapus data ini ?')" href="index.php?halaman=jadwalhapus&id=<?php echo $data['idjadwal']; ?>">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>