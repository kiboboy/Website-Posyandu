<html>
<title>LAPORAN PERKEMBANGAN ANAK</title>
<style type="text/css">
    body {
        -webkit-print-color-adjust: exact;
        padding: 50px;
    }

    #table {
        font-family: "Trebuchet MS", Arial, Helvetica, sans-serif;
        border-collapse: collapse;
        width: 100%;
        position: relative;
        bottom: 150px;
    }

    #table td,
    #table th {
        padding: 8px;
        padding-top: 15px;
        border: 1px solid black;
    }
    .kop{
        position: relative;
        bottom: 100px;
    }
    .ket{
        position: relative;
        bottom: 140px;
    }
    .title h1{
        position: relative;
        font-size: 25px;
        line-height: 1;
        bottom: 10px;
    }
    .logo img{
        position: relative;
        top: 145px;
        left: 75px;
    }
    .logo2 img{
        position: relative;
        top: 75px;
        left: 550px;
    }
    .title h2{
        position: relative;
        font-size: 18px;
        font-weight: 100;
        line-height: 1;

    }

    .garis{
        position: relative;
        bottom: 10px;
        width: 550px;
        border-bottom: 5px solid #000000;
        border-bottom-style:double ;
    }

    #table tr:nth-child(even) {
        background-color: #f2f2f2;
    }

    #table th {
        padding-top: 15px;
        padding-bottom: 15px;
        text-align: left;
        background-color: #4CAF50;
        color: white;
    }

    @page {
        size: auto;
        margin: 0;
    }
</style>

<?php
include('../koneksi.php');

// Ambil parameter filter dari URL
$tanggal = isset($_GET['tanggal']) ? $_GET['tanggal'] : "";
$idposyandu = isset($_GET['idposyandu']) ? $_GET['idposyandu'] : "";

// Ambil data posyandu (jika difilter)
$namaPosyandu = "Semua Posyandu";
if (!empty($idposyandu)) {
    $ambilposyandu = $koneksi->query("SELECT judul FROM posyandu WHERE idposyandu = '$idposyandu'");
    if ($ambilposyandu->num_rows > 0) {
        $namaPosyandu = $ambilposyandu->fetch_assoc()['judul'];
    }
}

// Query untuk menampilkan data perkembangan anak berdasarkan filter
$query = "SELECT perkembangan.*, anak.nama, posyandu.judul 
          FROM perkembangan 
          INNER JOIN anak ON perkembangan.idanak = anak.idanak 
          INNER JOIN posyandu ON perkembangan.idposyandu = posyandu.idposyandu 
          WHERE 1 ";

if (!empty($tanggal)) {
    $query .= " AND perkembangan.tanggal = '$tanggal' ";
}
if (!empty($idposyandu)) {
    $query .= " AND perkembangan.idposyandu = '$idposyandu' ";
}

$query .= " ORDER BY perkembangan.tanggal ASC";

$ambil = $koneksi->query($query);

// Fungsi untuk format tanggal
function tanggal($tgl)
{
    if (empty($tgl)) {
        return "Semua Tanggal";
    }
    $bulan = array(
        1 => "Januari",
        "Februari",
        "Maret",
        "April",
        "Mei",
        "Juni",
        "Juli",
        "Agustus",
        "September",
        "Oktober",
        "November",
        "Desember"
    );
    $tanggal = substr($tgl, 8, 2);
    $bulanText = $bulan[(int)substr($tgl, 5, 2)];
    $tahun = substr($tgl, 0, 4);
    return $tanggal . ' ' . $bulanText . ' ' . $tahun;
}
?>

<body>
    <table width="100%">
        <tr>
            <td>
                <div class="kop">
                <div class="logo">
                    <img src="assets/img/sijunjung.png" width="90" height="70">
                </div>
                <div class="logo2">
                    <img src="assets/img/dinkes.png" width="70" height="70">
                </div>
                <center>
                    <div class="title">
                        <h2>PEMERINTAH KABUPATEN SIJUNJUNG</h2>
                        <h1>DINAS KESEHATAN</h1>
                    </div>
                    <div class="garis"></div>
                </center>
                </div>
            </td>
        </tr>
    </table>
    <br>
    <div class="ket">
    <center>
        <h4>
            <b>LAPORAN DATA PERKEMBANGAN ANAK</b>
            <br>
            Tanggal: <?= tanggal($tanggal) ?> | Posyandu: <?= $namaPosyandu ?>
        </h4>
    </center>
    </div>
    <br>

    <table id="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Anak</th>
                <th>BB (kg)</th>
                <th>TB (cm)</th>
                <th>Jenis</th>
                <th>Keterangan</th>
                <th>Tanggal</th>
                <th>Usia</th>
                <th>Nama Posyandu</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $nomor = 1;
            while ($pecah = $ambil->fetch_assoc()) { ?>
                <tr>
                    <td><?= $nomor; ?></td>
                    <td><?= $pecah['nama']; ?></td>
                    <td><?= $pecah['bb']; ?></td>
                    <td><?= $pecah['tb']; ?></td>
                    <td><?= $pecah['jenis']; ?></td>
                    <td><?= $pecah['keterangan']; ?></td>
                    <td><?= date('d-m-Y', strtotime($pecah['tanggal'])); ?></td>
                    <td><?= $pecah['usia']; ?> tahun</td>
                    <td><?= $pecah['judul']; ?></td> <!-- Menampilkan nama posyandu -->
                </tr>
                <?php $nomor++; ?>
            <?php } ?>
        </tbody>
    </table>
</body>

<script>
    window.print();
</script>

</html>