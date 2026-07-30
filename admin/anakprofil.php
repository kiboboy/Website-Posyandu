<?php

// Ambil ID Anak dari URL
$id = $_GET['idanak'];

// Ambil data anak berdasarkan ID
$query = $koneksi->query("SELECT anak.*, orangtua.nama AS nama_ortu FROM anak 
                          JOIN orangtua ON anak.idorangtua = orangtua.idorangtua 
                          WHERE anak.idanak = '$id'");
$data = $query->fetch_assoc();

// Jika data tidak ditemukan
if (!$data) {
    echo "<script>alert('Data tidak ditemukan');</script>";
    echo "<script>location='index.php?halaman=anakdaftar';</script>";
    exit;
}

// Ambil riwayat imunisasi anak
$queryImunisasi = $koneksi->query("SELECT * FROM imunisasi WHERE idanak = '$id' ORDER BY tanggalimunisasi DESC");

// Ambil data perkembangan anak untuk grafik
$queryPerkembangan = $koneksi->query("SELECT * FROM perkembangan WHERE idanak = '$id' ORDER BY tanggal ASC");

$tanggal = [];
$berat_badan = [];
$tinggi_badan = [];

while ($perkembangan = $queryPerkembangan->fetch_assoc()) {
    $tanggal[] = $perkembangan['tanggal'];
    $berat_badan[] = $perkembangan['bb'];
    $tinggi_badan[] = $perkembangan['tb'];
}
?>

<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Profil Anak</h6>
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
                                <th>Nama Anak</th>
                                <td><?= $data['nama']; ?></td>
                            </tr>
                            <tr>
                                <th>Tempat Lahir</th>
                                <td><?= $data['tempatlahir']; ?></td>
                            </tr>
                            <tr>
                                <th>Tanggal Lahir</th>
                                <td><?= $data['tanggallahir']; ?></td>
                            </tr>
                            <tr>
                                <th>Jenis Kelamin</th>
                                <td><?= $data['jeniskelamin']; ?></td>
                            </tr>
                            <tr>
                                <th>Nama Orang Tua</th>
                                <td><?= $data['nama_ortu']; ?></td>
                            </tr>
                        </table>
                    </div>
                </div>

                <h5 class="mt-4 font-weight-bold text-primary">Riwayat Imunisasi</h5>
                <table class="table table-bordered">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>No</th>
                            <th>Tanggal Imunisasi</th>
                            <th>Jenis Imunisasi</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        while ($imunisasi = $queryImunisasi->fetch_assoc()) :
                        ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $imunisasi['tanggalimunisasi']; ?></td>
                                <td><?= $imunisasi['jenisimunisasi']; ?></td>
                                <td><?= $imunisasi['status']; ?></td>
                            </tr>
                        <?php endwhile; ?>

                        <?php if ($queryImunisasi->num_rows == 0) : ?>
                            <tr>
                                <td colspan="4" class="text-center">Tidak ada data imunisasi</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>

                <h5 class="mt-4 font-weight-bold text-primary">Grafik Perkembangan Anak</h5>
                <div class="card shadow mb-4">
                    <div class="card-header bg-primary text-white">
                        <h6 class="m-0">Grafik Berat Badan & Tinggi Badan</h6>
                    </div>
                    <div class="card-body">
                        <canvas id="perkembanganChart"></canvas>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    var ctx = document.getElementById('perkembanganChart').getContext('2d');
    var perkembanganChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode($tanggal) ?>,
            datasets: [{
                    label: 'Berat Badan (kg)',
                    data: <?= json_encode($berat_badan) ?>,
                    borderColor: 'blue',
                    backgroundColor: 'rgba(0, 0, 255, 0.1)',
                    fill: true
                },
                {
                    label: 'Tinggi Badan (cm)',
                    data: <?= json_encode($tinggi_badan) ?>,
                    borderColor: 'green',
                    backgroundColor: 'rgba(0, 255, 0, 0.1)',
                    fill: true
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                }
            },
            scales: {
                x: {
                    title: {
                        display: true,
                        text: 'Tanggal'
                    }
                },
                y: {
                    title: {
                        display: true,
                        text: 'Nilai'
                    }
                }
            }
        }
    });
</script>