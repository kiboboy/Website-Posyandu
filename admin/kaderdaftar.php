<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <a href="index.php?halaman=kadertambah" class="btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Akun Kader
    </a>
    <a href="kadercetak.php" target="_blank" class="btn btn-sm btn-primary shadow-sm float-right pull-right"><i class="fas fa-print fa-sm text-white-50"></i> Cetak Data Kader</a>

</div>

<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Daftar Akun Kader</h6>
            </div>
            <div class="card-body">
                <table class="table table-bordered" id="table">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Jabatan</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>No HP</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $result = $koneksi->query("SELECT * FROM kader ORDER BY idkader DESC");
                        while ($data = $result->fetch_assoc()) :
                        ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $data['nama']; ?></td>
                                <td><?= $data['jabatan']; ?></td>
                                <td><?= $data['username']; ?></td>
                                <td><?= $data['email']; ?></td>
                                <td><?= $data['nohp']; ?></td>
                                <td>
                                    <a class="btn btn-success btn-sm" href="index.php?halaman=kaderprofil&id=<?= $data['idkader']; ?>">Profil</a>
                                    <a class="btn btn-primary btn-sm" href="index.php?halaman=kaderedit&id=<?= $data['idkader']; ?>">Edit</a>
                                    <a class="btn btn-danger btn-sm" onclick="return confirm('Hapus akun ini?')" href="index.php?halaman=kaderhapus&id=<?= $data['idkader']; ?>">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>