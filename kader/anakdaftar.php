<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <a href="index.php?halaman=anaktambah" class="btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Anak
    </a>
</div>

<!-- Filter & Cetak -->
<form method="GET" action="" class="mb-3">
    <input type="hidden" name="halaman" value="anakdaftar">
    <div class="row">
        <!-- Filter Jenis Kelamin -->
        <div class="col-md-6">
            <label><b>Filter Jenis Kelamin:</b></label>
            <select name="filter_gender" class="form-control" onchange="this.form.submit()">
                <option value="">Semua Anak</option>
                <option value="Laki-laki" <?= (isset($_GET['filter_gender']) && $_GET['filter_gender'] == "Laki-laki") ? "selected" : "" ?>>Laki-laki</option>
                <option value="Perempuan" <?= (isset($_GET['filter_gender']) && $_GET['filter_gender'] == "Perempuan") ? "selected" : "" ?>>Perempuan</option>
            </select>
        </div>

        <!-- Button Cetak Data -->
        <div class="col-md-6 d-flex align-items-end">
            <a href="anakcetak.php?filter_gender=<?= isset($_GET['filter_gender']) ? $_GET['filter_gender'] : '' ?>" target="_blank" class="btn btn-danger">
                <i class="fas fa-print"></i> Cetak Data
            </a>
        </div>
    </div>
</form>

<!-- Data Anak -->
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
                        $filter_gender = isset($_GET['filter_gender']) ? $_GET['filter_gender'] : '';

                        // Query Data Anak dengan Filter Jenis Kelamin
                        $query = "SELECT anak.*, orangtua.nama AS nama_ortu FROM anak 
                                  JOIN orangtua ON anak.idorangtua = orangtua.idorangtua";

                        if (!empty($filter_gender)) {
                            $query .= " WHERE anak.jeniskelamin = '$filter_gender'";
                        }

                        $query .= " ORDER BY anak.idanak DESC";
                        $result = $koneksi->query($query);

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
                                    <a class="btn btn-warning m-1" href="index.php?halaman=anakprofil&idanak=<?= $data['idanak']; ?>">Profil</a>
                                    <a class="btn btn-success m-1" href="index.php?halaman=perkembangandaftar&idanak=<?= $data['idanak']; ?>">Lihat Perkembangan</a>
                                    <a class="btn btn-primary m-1" href="index.php?halaman=anakedit&id=<?= $data['idanak']; ?>">Edit</a>
                                    <a class="btn btn-danger m-1" onclick="return confirm('Apakah anda yakin ingin menghapus data ini?')"
                                        href="index.php?halaman=anakhapus&id=<?= $data['idanak']; ?>">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>