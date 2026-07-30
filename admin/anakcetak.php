<html>
<title>LAPORAN </title>
<style type="text/css">
    body {
        -webkit-print-color-adjust: exact;
        padding: 50px;
    }

    #table {
        font-family: "Trebuchet MS", Arial, Helvetica, sans-serif;
        border-collapse: collapse;
        width: 100%;
    }

    #table td,
    #table th {
        padding: 8px;
        padding-top: 15px;
        border: 1px solid black;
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

$filter_gender = isset($_GET['filter_gender']) ? $_GET['filter_gender'] : '';

// Query Data Anak sesuai Filter
$query = "SELECT anak.*, orangtua.nama AS nama_ortu FROM anak 
          JOIN orangtua ON anak.idorangtua = orangtua.idorangtua";

if (!empty($filter_gender)) {
    $query .= " WHERE anak.jeniskelamin = '$filter_gender'";
}

$query .= " ORDER BY anak.idanak DESC";
$result = $koneksi->query($query);
// Fungsi untuk format tanggal
function tanggal($tgl)
{
    if ($tgl == "Semua Tanggal") {
        return $tgl;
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
                <center>
                    <font size="4"><b>DATA ANAK</b></font><br>
                </center>
            </td>
        </tr>
    </table>
    <br>

    <table id="table">
        <thead>
            <tr>
                <th>No</th>
                <th>NIK</th>
                <th>Nama Anak</th>
                <th>Tempat Lahir</th>
                <th>Tanggal Lahir</th>
                <th>Jenis Kelamin</th>
                <th>Nama Orangtua</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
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
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>

<script>
    window.print();
</script>

</html>