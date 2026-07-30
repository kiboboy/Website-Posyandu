<?php
include('../koneksi.php');

// Ambil ID Anak dari URL
$id = $_GET['idanak'];

// Ambil data anak dan orangtua
$query = $koneksi->query("SELECT anak.*, orangtua.nama AS nama_ortu FROM anak 
                          JOIN orangtua ON anak.idorangtua = orangtua.idorangtua 
                          WHERE anak.idanak = '$id'");
$data = $query->fetch_assoc();

// Jika data tidak ditemukan
if (!$data) {
    echo "<script>alert('Data tidak ditemukan');</script>";
    echo "<script>location='index.php';</script>";
    exit;
}

// Ambil riwayat imunisasi anak
$queryImunisasi = $koneksi->query("SELECT * FROM imunisasi WHERE idanak = '$id' ORDER BY tanggalimunisasi DESC");

// Ambil data perkembangan anak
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

<html>

<head>
    <title>Laporan Data Anak</title>
    <style>
        body {
            -webkit-print-color-adjust: exact;
            padding: 30px;
            font-family: Arial, sans-serif;
        }

        #table {
            font-family: "Trebuchet MS", Arial, Helvetica, sans-serif;
            border-collapse: collapse;
            width: 100%;
        }

        #table td,
        #table th {
            padding: 8px;
            border: 1px solid black;
        }

        #table tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        #table th {
            background-color: #4CAF50;
            color: white;
            text-align: left;
        }

        h3 {
            text-align: center;
        }

        @page {
            size: auto;
            margin: 0;
        }

        .chart-container {
            width: 60%;
            margin: 20px auto;
            display: flex;
            justify-content: center;
            padding: 30px;
        }

        .print-btn {
            display: block;
            margin: 20px auto;
            padding: 10px 20px;
            font-size: 16px;
            background-color: #28a745;
            color: white;
            border: none;
            cursor: pointer;
        }

        @media print {
            .print-btn {
                display: none;
            }
        }
    </style>
</head>

<body>
    <h3>LAPORAN DATA ANAK</h3>

    <h4>Data Anak</h4>
    <table id="table">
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

    <h4>Riwayat Imunisasi</h4>
    <table id="table">
        <thead>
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

    <h4>Grafik Perkembangan Anak</h4>
    <div class="chart-container">
        <canvas id="perkembanganChart"></canvas>
    </div>
    <button class="print-btn" onclick="window.print()">Cetak Laporan</button>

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


</body>

</html>