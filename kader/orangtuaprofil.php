<?php

// Ambil ID Orangtua dari URL
$id = $_GET['id'];

// Ambil data orangtua berdasarkan ID
$query = $koneksi->query("SELECT * FROM orangtua WHERE idorangtua = '$id'");
$data = $query->fetch_assoc();

// Jika data tidak ditemukan
if (!$data) {
    echo "<script>alert('Data tidak ditemukan');</script>";
    echo "<script>location='index.php?halaman=orangtualist';</script>";
    exit;
}

// Ambil daftar anak yang terkait dengan orang tua ini
$queryAnak = $koneksi->query("SELECT * FROM anak WHERE idorangtua = '$id'");
?>

<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Profil Orang Tua</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 text-center">
                        <img src="../foto/default.png" class="img-thumbnail mb-3" width="150">
                    </div>
                    <div class="col-md-8">
                        <table class="table table-bordered">
                            <tr>
                                <th>NIK</th>
                                <td><?= $data['nik']; ?></td>
                            </tr>
                            <tr>
                                <th>Nama</th>
                                <td><?= $data['nama']; ?></td>
                            </tr>
                            <tr>
                                <th>Jenis Kelamin</th>
                                <td><?= $data['jeniskelamin']; ?></td>
                            </tr>
                            <tr>
                                <th>Username</th>
                                <td><?= $data['username']; ?></td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td><?= $data['email']; ?></td>
                            </tr>
                            <tr>
                                <th>No HP</th>
                                <td><?= $data['nohp']; ?></td>
                            </tr>
                            <tr>
                                <th>Posyandu</th>
                                <td><?= $data['posyandu']; ?></td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td><?= $data['status']; ?></td>
                            </tr>
                        </table>
                    </div>
                </div>

                <h5 class="mt-4 font-weight-bold text-primary">Daftar Anak</h5>
                <table class="table table-bordered">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>No</th>
                            <th>NIK</th>
                            <th>Nama Anak</th>
                            <th>Jenis Kelamin</th>
                            <th>Tanggal Lahir</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        while ($anak = $queryAnak->fetch_assoc()) :
                        ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $anak['nik']; ?></td>
                                <td><?= $anak['nama']; ?></td>
                                <td><?= $anak['jeniskelamin']; ?></td>
                                <td><?= $anak['tanggallahir']; ?></td>
                              
                            </tr>
                        <?php endwhile; ?>

                        <?php if ($queryAnak->num_rows == 0) : ?>
                            <tr>
                                <td colspan="5" class="text-center">Tidak ada data anak</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>