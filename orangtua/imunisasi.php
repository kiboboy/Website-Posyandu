<?php include 'header.php'; ?>

<section class="hero-wrap hero-wrap-2" style="background-image: url('../foto/Ilustrasi_Posyandu_Siklus_Hidup.png');" data-stellar-background-ratio="0.5">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-end justify-content-center">
            <div class="col-md-9 ftco-animate mb-5 text-center">
                <p class="breadcrumbs mb-0"><span class="mr-2"><a>Home <i class="fa fa-chevron-right"></i></a></span><span>Imunisasi </span></p>
                <h2 class="mb-0 bread">Imunisasi</h2>
            </div>
        </div>
    </div>
</section>
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card shadow mb-4">
            <div class="card-body">
                <table class="table table-bordered" id="table">
                    <thead class="bg-primary text-white">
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
                        $idorangtua = $_SESSION["pengguna"]['idorangtua'];

                        $result = $koneksi->query("SELECT imunisasi.*, anak.idanak,anak.nama as namaanak, orangtua.idorangtua FROM imunisasi 
                        LEFT JOIN anak ON imunisasi.idanak=anak.idanak 
                        LEFT JOIN orangtua ON anak.idorangtua=orangtua.idorangtua 
                        WHERE anak.idorangtua = '$idorangtua'
                        ORDER BY imunisasi.idimunisasi DESC");
                        while ($data = $result->fetch_array()) :
                        ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $data['namaanak']; ?></td>
                                <td><?= $data['tanggalimunisasi']; ?></td>
                                <td><?= $data['jenisimunisasi']; ?></td>
                                <td><?= $data['status']; ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>