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


$query = "SELECT * FROM imunisasi LEFT JOIN anak ON imunisasi.idanak=anak.idanak ORDER BY idimunisasi DESC";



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
                    <font size="4"><b>DATA IMUNISASI</b></font><br>
                </center>
            </td>
        </tr>
    </table>
    <br>

    <table id="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Anak</th>
                <th>Tanggal Imunisasi</th>
                <th>Jenis Imunisasi</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            while ($data = $result->fetch_array()) :
            ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $data['nama']; ?></td>
                    <td><?= tanggal($data['tanggalimunisasi']); ?></td>
                    <td><?= $data['jenisimunisasi']; ?></td>
                    <td><?= $data['status']; ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>

<script>
    window.print();
</script>

</html>