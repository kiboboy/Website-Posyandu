<?php

// Ambil ID Kader dari URL
$id = $_GET['id'];

// Ambil data kader berdasarkan ID
$query = $koneksi->query("SELECT * FROM kader WHERE idkader = '$id'");
$data = $query->fetch_assoc();

// Jika data tidak ditemukan
if (!$data) {
    echo "<script>alert('Data tidak ditemukan');</script>";
    echo "<script>location='index.php?halaman=kaderdaftar';</script>";
    exit;
}
?>

<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Profil Kader</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 text-center">
                        <img src="../foto/default.png" class="img-thumbnail mb-3" width="150">
                    </div>
                    <div class="col-md-8">
                        <table class="table table-bordered">
                            <tr>
                                <th>Nama</th>
                                <td><?= $data['nama']; ?></td>
                            </tr>
                            <tr>
                                <th>Jabatan</th>
                                <td><?= $data['jabatan']; ?></td>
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
                        </table>
                    </div>
                </div>
                <a href="index.php?halaman=kaderdaftar" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>