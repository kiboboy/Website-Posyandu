<?php
include('../koneksi.php');

// Ambil daftar anak untuk dropdown
$anak_query = $koneksi->query("SELECT * FROM anak");
$anak_list = [];
while ($row = $anak_query->fetch_assoc()) {
    $anak_list[] = $row;
}

// Ambil data perkembangan berdasarkan anak yang dipilih
$idanak = isset($_GET['idanak']) ? $_GET['idanak'] : '';

$query = "SELECT a.nama AS nama_anak, p.tanggal, p.bb, p.tb 
          FROM perkembangan p 
          JOIN anak a ON p.idanak = a.idanak";

if (!empty($idanak)) {
    $query .= " WHERE p.idanak = '$idanak'";
}

$query .= " ORDER BY p.tanggal ASC";

$data_perkembangan = $koneksi->query($query);

$nama_anak = [];
$tanggal = [];
$berat_badan = [];
$tinggi_badan = [];
$total_bb = 0;
$total_tb = 0;

while ($row = $data_perkembangan->fetch_assoc()) {
    $nama_anak[] = $row['nama_anak'];
    $tanggal[] = $row['tanggal'];
    $berat_badan[] = $row['bb'];
    $tinggi_badan[] = $row['tb'];
    $total_bb += $row['bb'];
    $total_tb += $row['tb'];
}
?>

<div class="container mt-4">
    <h2 class="text-center">Grafik Perkembangan Anak</h2>

    <!-- Filter berdasarkan Anak -->
    <form method="GET" action="index.php" class="mb-3 d-flex">
        <input type="hidden" name="halaman" value="laporan">
        <label for="idanak" class="mr-2">Pilih Anak:</label>
        <select name="idanak" id="idanak" class="form-control mr-2">
            <option value="">Semua Anak</option>
            <?php foreach ($anak_list as $anak) : ?>
                <option value="<?= $anak['idanak'] ?>" <?= ($anak['idanak'] == $idanak) ? 'selected' : '' ?>>
                    <?= $anak['nama'] ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-primary btn-sm">Tampilkan</button>
    </form>

    <!-- Keterangan Berat & Tinggi Badan -->
    <?php if (!empty($idanak) && !empty($tanggal)) : ?>
        <div class="alert alert-info">
            <h5>Informasi Terbaru Perkembangan <?= htmlspecialchars($nama_anak[0] ?? "Anak") ?></h5>
            <p><strong>Berat Badan :</strong> <?= end($berat_badan) ?> kg</p>
            <p><strong>Tinggi Badan :</strong> <?= end($tinggi_badan) ?> cm</p>
            <p><strong>Tanggal Pengukuran:</strong> <?= date('d-m-Y', strtotime(end($tanggal))) ?></p>
        </div>
    <?php endif; ?>


    <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white">
            <h6 class="m-0">Grafik Berat Badan & Tinggi Badan</h6>
        </div>
        <div class="card-body">
            <canvas id="perkembanganChart"></canvas>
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