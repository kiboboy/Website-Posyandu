<?php
session_start();
include '../koneksi.php';
function rupiah($angka)
{
    if ($angka != "") {
        $angkafix = $angka;
    } else {
        $angkafix = 0;
    }
    $hasilrupiah = "Rp " . number_format($angkafix, 2, ',', '.');
    return $hasilrupiah;
}
if (!isset($_SESSION['pengguna']['idadmin'])) {
    echo "<script>alert('Anda Harus Login');</script>";
    echo "<script>location='../loginadmin.php';</script>";
    exit();
}
function tanggal($tgl)
{
    $tanggal = substr($tgl, 8, 2);
    $bulan = getBulan(substr($tgl, 5, 2));
    $tahun = substr($tgl, 0, 4);
    return $tanggal . ' ' . $bulan . ' ' . $tahun;
}
function getBulan($bln)
{
    switch ($bln) {
        case 1:
            return "Januari";
            break;
        case 2:
            return "Februari";
            break;
        case 3:
            return "Maret";
            break;
        case 4:
            return "April";
            break;
        case 5:
            return "Mei";
            break;
        case 6:
            return "Juni";
            break;
        case 7:
            return "Juli";
            break;
        case 8:
            return "Agustus";
            break;
        case 9:
            return "September";
            break;
        case 10:
            return "Oktober";
            break;
        case 11:
            return "November";
            break;
        case 12:
            return "Desember";
            break;
    }
}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Posyandu - Admin</title>
    <link rel="icon" type="image/x-icon" href="../foto/TNGR.png">
    <link href="css/css/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="css/css//sb-admin-2.min.css" rel="stylesheet">
    <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />
    <link rel="stylesheet" href="assets/DataTables/DataTables-1.10.18/css/dataTables.bootstrap4.min.css">
    <link href="css/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <script src="assets/ckeditor/ckeditor.js"></script>
    <link rel="icon" type="image/x-icon" href="../foto/logo-TNGR.jpg">
    <style>
        .nav-link {
            padding: 8px !important;
            /* Hapus padding */
            margin-bottom: 2px !important;
            /* Kurangi jarak antar menu */
        }
        .sidebar{
            font-size: 30px;
        }
    </style>
</head>


<body id="page-top">
    <div id="wrapper">
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php?halaman=beranda">
                <div class="sidebar-brand-icon">
                    <i class="fas fa-user-circle"></i>
                </div>
                <div class="sidebar-brand-text mx-3"><?= $_SESSION['pengguna']['nama'] ?></div>
            </a>
            <hr class="sidebar-divider">
            <div class="sidebar">
            <li class="nav-item">
                <a class="nav-link" href="index.php?halaman=beranda">
                    <i class="fas fa-fw fa-book"></i>
                    <span>Dashboard</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="index.php?halaman=artikeldaftar">
                    <i class="fas fa-fw fa-list"></i>
                    <span>Artikel</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="index.php?halaman=posyandudaftar">
                    <i class="fas fa-fw fa-list"></i>
                    <span>Posyandu</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="index.php?halaman=orangtuadaftar">
                    <i class="fas fa-fw fa-list"></i>
                    <span>Orang Tua</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="index.php?halaman=anakdaftar">
                    <i class="fas fa-fw fa-list"></i>
                    <span>Anak</span></a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="index.php?halaman=kaderdaftar">
                    <i class="fas fa-fw fa-list"></i>
                    <span>Kader</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="index.php?halaman=imunisasidaftar">
                    <i class="fas fa-fw fa-list"></i>
                    <span>Imunisasi</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="index.php?halaman=laporan">
                    <i class="fas fa-fw fa-list"></i>
                    <span>Grafik</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="index.php?halaman=laporanperkembangan">
                    <i class="fas fa-fw fa-list"></i>
                    <span>Laporan Perkembangan</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="index.php?halaman=profil">
                    <i class="fas fa-fw fa-list"></i>
                    <span>Profil</span></a>
            </li>
            </div>

        </ul>
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item dropdown no-arrow">
                            <a onClick="return confirm('Apakah Anda Yakin Ingin Keluar ?');" class="nav-link" href="index.php?halaman=logout">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small"> Keluar</span>
                            </a>
                        </li>
                    </ul>
                </nav>
                <div class="container-fluid">
                    <div id="page-inner">
                        <?php
                        if (isset($_GET['halaman'])) {
                            if ($_GET['halaman'] == "profil") {
                                include 'profil.php';
                            } elseif ($_GET['halaman'] == "logout") {
                                include 'logout.php';
                            } elseif ($_GET['halaman'] == "artikeldaftar") {
                                include 'artikeldaftar.php';
                            } elseif ($_GET['halaman'] == "artikeltambah") {
                                include 'artikeltambah.php';
                            } elseif ($_GET['halaman'] == "artikeledit") {
                                include 'artikeledit.php';
                            } elseif ($_GET['halaman'] == "artikelhapus") {
                                include 'artikelhapus.php';
                            } elseif ($_GET['halaman'] == "posyandudaftar") {
                                include 'posyandudaftar.php';
                            } elseif ($_GET['halaman'] == "posyandutambah") {
                                include 'posyandutambah.php';
                            } elseif ($_GET['halaman'] == "posyanduedit") {
                                include 'posyanduedit.php';
                            } elseif ($_GET['halaman'] == "posyanduhapus") {
                                include 'posyanduhapus.php';
                            } elseif ($_GET['halaman'] == "orangtuaprofil") {
                                include 'orangtuaprofil.php';
                            } elseif ($_GET['halaman'] == "anakprofil") {
                                include 'anakprofil.php';
                            } elseif ($_GET['halaman'] == "orangtuadaftar") {
                                include 'orangtuadaftar.php';
                            } elseif ($_GET['halaman'] == "orangtuatambah") {
                                include 'orangtuatambah.php';
                            } elseif ($_GET['halaman'] == "orangtuaedit") {
                                include 'orangtuaedit.php';
                            } elseif ($_GET['halaman'] == "orangtuahapus") {
                                include 'orangtuahapus.php';
                            } elseif ($_GET['halaman'] == "anakdaftar") {
                                include 'anakdaftar.php';
                            } elseif ($_GET['halaman'] == "anaktambah") {
                                include 'anaktambah.php';
                            } elseif ($_GET['halaman'] == "anakedit") {
                                include 'anakedit.php';
                            } elseif ($_GET['halaman'] == "anakhapus") {
                                include 'anakhapus.php';
                            } elseif ($_GET['halaman'] == "perkembangandaftar") {
                                include 'perkembangandaftar.php';
                            } elseif ($_GET['halaman'] == "perkembangantambah") {
                                include 'perkembangantambah.php';
                            } elseif ($_GET['halaman'] == "perkembanganedit") {
                                include 'perkembanganedit.php';
                            } elseif ($_GET['halaman'] == "perkembanganhapus") {
                                include 'perkembanganhapus.php';
                         
                            } elseif ($_GET['halaman'] == "kaderprofil") {
                                include 'kaderprofil.php';
                            } elseif ($_GET['halaman'] == "kaderdaftar") {
                                include 'kaderdaftar.php';
                            } elseif ($_GET['halaman'] == "kadertambah") {
                                include 'kadertambah.php';
                            } elseif ($_GET['halaman'] == "kaderedit") {
                                include 'kaderedit.php';
                            } elseif ($_GET['halaman'] == "kaderhapus") {
                                include 'kaderhapus.php';
                            } elseif ($_GET['halaman'] == "beranda") {
                                include 'beranda.php';
                            } elseif ($_GET['halaman'] == "laporan") {
                                include 'laporan.php';
                            } elseif ($_GET['halaman'] == "imunisasidaftar") {
                                include 'imunisasidaftar.php';
                            } elseif ($_GET['halaman'] == "imunisasitambah") {
                                include 'imunisasitambah.php';
                            } elseif ($_GET['halaman'] == "imunisasiedit") {
                                include 'imunisasiedit.php';
                            } elseif ($_GET['halaman'] == "imunisasihapus") {
                                include 'imunisasihapus.php';
                            } elseif ($_GET['halaman'] == "laporanperkembangan") {
                                include 'laporanperkembangan.php';
                            }
                        } else {
                            include 'beranda.php';
                        }
                        ?>
                    </div>
                </div>
            </div>
            <script src="assets/js/jquery-1.10.2.js"></script>
            <script src="assets/js/bootstrap.min.js"></script>
            <script src="assets/js/jquery.metisMenu.js"></script>
            <script src="assets/js/morris/raphael-2.1.0.min.js"></script>
            <script src="assets/js/morris/morris.js"></script>
            <script src="css/js/sb-admin-2.min.js"></script>
            <script src="assets/js/jquery.min.js"></script>
            <script src="assets/js/bootstrap.bundle.min.js"></script>
            <script src="assets/DataTables/DataTables-1.10.18/js/jquery.dataTables.min.js"></script>
            <script src="assets/DataTables/DataTables-1.10.18/js/dataTables.bootstrap4.min.js"></script>
            <script src="assets/DataTables/JSZip-2.5.0/jszip.min.js"></script>
            <script src="assets/DataTables/pdfmake-0.1.36/pdfmake.min.js"></script>
            <script src="assets/DataTables/pdfmake-0.1.36/vfs_fonts.js"></script>
            <script src="assets/DataTables/Buttons-1.5.6/js/buttons.html5.min.js"></script>
            <script src="assets/DataTables/Buttons-1.5.6/js/buttons.print.min.js"></script>
            <script src="assets/DataTables/Buttons-1.5.6/js/buttons.colvis.min.js"></script>
            <script>
                $(document).ready(function() {
                    var table = $('#table').DataTable({
                        buttons: ['csv', 'print', 'excel', 'pdf'],
                        dom: "<'row'<'col-md-3'l><'col-md-5'B><'col-md-4'f>>" +
                            "<'row'<'col-md-12'tr>>" +
                            "<'row'<'col-md-5'i><'col-md-7'p>>",
                        lengthMenu: [
                            [5, 10, 25, 50, 100, -1],
                            [5, 10, 25, 50, 100, "ALL"]
                        ]
                    });

                    table.buttons().container()
                        .appendTo('#table_wrapper .col-md-5:eq(0)');
                });
            </script>
</body>

</html>