<?php

// Ambil daftar anak untuk dropdown filter
$anak_result = $koneksi->query("SELECT * FROM anak");
$anak_options = [];
while ($anak = $anak_result->fetch_assoc()) {
    $anak_options[] = $anak;
}

// Ambil ID anak yang dipilih dari form (jika ada)
$id_anak = isset($_POST['idanak']) ? $_POST['idanak'] : '';

// Query data perkembangan anak berdasarkan ID yang dipilih
$query = "
    SELECT a.nama AS nama_anak, p.tanggal, p.bb, p.tb 
    FROM perkembangan p 
    JOIN anak a ON p.idanak = a.idanak 
    WHERE 1 ";

if (!empty($id_anak)) {
    $query .= " AND p.idanak = '$id_anak'";
}

$query .= " ORDER BY p.tanggal ASC";

$data_perkembangan = $koneksi->query($query);

// Variabel untuk grafik
$nama_anak = '';
$tanggal = [];
$berat_badan = [];
$tinggi_badan = [];

while ($row = $data_perkembangan->fetch_assoc()) {
    $nama_anak = $row['nama_anak'];
    $tanggal[] = $row['tanggal'];
    $berat_badan[] = $row['bb'];
    $tinggi_badan[] = $row['tb'];
}
?>

<div class="container mt-4">
    <h2 class="text-center">Laporan Grafik Perkembangan Anak</h2>

    <!-- Filter Pilihan Anak -->
    <form method="POST" class="mb-4">
        <label for="idanak"><b>Pilih Anak:</b></label>
        <select name="idanak" id="idanak" class="form-control">
            <option value="-" readonly>-- Pilih Anak --</option>
            <?php foreach ($anak_options as $anak) : ?>
                <option value="<?= $anak['idanak']; ?>" <?= ($id_anak == $anak['idanak']) ? 'selected' : ''; ?>>
                    <?= $anak['nama']; ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-primary mt-2">Filter</button>
    </form>
    <?php if (isset($_POST['idanak'])) { ?>
        <!-- Grafik -->
        <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white">
                <h6 class="m-0">Grafik Berat Badan & Tinggi Badan <?= $nama_anak ? "($nama_anak)" : ''; ?></h6>
            </div>
            <div class="card-body">
                <canvas id="perkembanganChart"></canvas>
            </div>
        </div>
    <?php } ?>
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
                    fill: false
                },
                {
                    label: 'Tinggi Badan (cm)',
                    data: <?= json_encode($tinggi_badan) ?>,
                    borderColor: 'green',
                    fill: false
                }
            ]
        },
        options: {
            responsive: true,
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