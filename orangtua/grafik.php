<?php include 'header.php'; ?>
<?php

$idorangtua = $_SESSION['pengguna']['idorangtua'];
$anak_result = $koneksi->query("SELECT * FROM anak WHERE idorangtua = '$idorangtua'");
$anak_options = [];
while ($anak = $anak_result->fetch_assoc()) {
    $anak_options[] = $anak;
}

// Ambil ID anak yang dipilih dari form (jika ada)
$idanak = isset($_GET['idanak']) ? $_GET['idanak'] : '';

// Q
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
<section class="hero-wrap hero-wrap-2" style="background-image: url('../foto/Ilustrasi_Posyandu_Siklus_Hidup.png');" data-stellar-background-ratio="0.5">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-end justify-content-center">
            <div class="col-md-9 ftco-animate mb-5 text-center">
                <p class="breadcrumbs mb-0"><span class="mr-2"><a>Home <i class="fa fa-chevron-right"></i></a></span><span>Grafik </span></p>
                <h2 class="mb-0 bread">Grafik</h2>
            </div>
        </div>
    </div>
</section>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-12 col-lg-8">
            <div class="card shadow">
                <div class="card-body">
                    <form method="GET" action="" class="mb-3 d-flex">
                        <label for="idanak" class="mr-2">Pilih Anak:</label>
                        <select name="idanak" id="idanak" class="form-control mr-2">
                            <option value="">Semua Anak</option>
                            <?php foreach ($anak_options as $anak) : ?>
                                <option value="<?= $anak['idanak'] ?>" <?= ($anak['idanak'] == $idanak) ? 'selected' : '' ?>>
                                    <?= $anak['nama'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-primary btn-sm">Tampilkan</button>
                    </form>

       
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
</div>
<?php include 'footer.php'; ?>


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