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

$query = "SELECT * FROM posyandu order by idposyandu desc";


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
                    <font size="4"><b>DATA POSYANDU</b></font><br>
                </center>
            </td>
        </tr>
    </table>
    <br>
 
    <table id="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Posyandu</th>
                <th>Alamat</th>
                <th>Jumlah Kader</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $nomor = 1;
            while ($pecah = $ambil->fetch_assoc()) { ?>
                <tr>
                    <td><?= $nomor; ?></td>
                    <td><?= $pecah['judul']; ?></td>
                    <td><?= $pecah['alamat']; ?></td>
                    <td><?= $pecah['jumlah_kader']; ?></td>
                    <td><?= $pecah['deskripsi']; ?></td>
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