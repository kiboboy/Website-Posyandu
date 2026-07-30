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
        font-size: 13px;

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

$query = ("SELECT * FROM orangtua ORDER BY idorangtua DESC");


$ambil = $koneksi->query($query);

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
                    <font size="4"><b>DATA ORANGTUA</b></font><br>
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
                <th>Nama</th>
                <th>Jenis Kelamin</th>
                <th>Username</th>
                <th>Email</th>
                <th>No HP</th>
                <th>Posyandu</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $nomor = 1;
            while ($data = $ambil->fetch_assoc()) { ?>
                <tr>
                    <td><?= $nomor; ?></td>
                    <td><?= $data['nik']; ?></td>
                    <td><?= $data['nama']; ?></td>
                    <td><?= $data['jeniskelamin']; ?></td>
                    <td><?= $data['username']; ?></td>
                    <td><?= $data['email']; ?></td>
                    <td><?= $data['nohp']; ?></td>
                    <td><?= $data['posyandu']; ?></td>
                    <td><?= $data['status']; ?></td>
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