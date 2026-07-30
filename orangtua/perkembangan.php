<?php include 'header.php'; ?>

<section class="hero-wrap hero-wrap-2" style="background-image: url('../foto/Ilustrasi_Posyandu_Siklus_Hidup.png');" data-stellar-background-ratio="0.5">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-end justify-content-center">
            <div class="col-md-9 ftco-animate mb-5 text-center">
                <p class="breadcrumbs mb-0"><span class="mr-2"><a>Home <i class="fa fa-chevron-right"></i></a></span><span>Perkembangan Anak </span></p>
                <h2 class="mb-0 bread">Perkembangan Anak</h2>
            </div>
        </div>
    </div>
</section>
<section id="home-section" class="hero">
    <div class="row">

        <div class="col-md-12 mb-4">

            <div class="card shadow mb-4">
                <div class="card-header py-3">
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th>No</th>
                                <th>BB (kg)</th>
                                <th>TB (cm)</th>
                                <th>Jenis</th>
                                <th>Keterangan</th>
                                <th>Posyandu</th>
                                <th>Tanggal</th>
                                <th>Usia (bulan)</th>
                                <th>Status Gizi</th>
                                <th>Foto</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $idanak = $_GET['id'];
                            $result = $koneksi->query("SELECT perkembangan.*, posyandu.judul AS nama_posyandu 
                                                   FROM perkembangan 
                                                   JOIN posyandu ON perkembangan.idposyandu = posyandu.idposyandu 
                                                   WHERE perkembangan.idanak='$idanak' 
                                                   ORDER BY perkembangan.idperkembangan DESC");
                            while ($data = $result->fetch_array()) :
                            ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $data['bb']; ?></td>
                                    <td><?= $data['tb']; ?></td>
                                    <td><?= $data['jenis']; ?></td>
                                    <td><?= $data['keterangan']; ?></td>
                                    <td><?= $data['nama_posyandu']; ?></td>
                                    <td><?= $data['tanggal']; ?></td>
                                    <td><?= $data['usia']; ?></td>
                                    <td><?= $data['status_gizi']; ?></td>

                                    <td><img src="../foto/<?= $data['foto']; ?>" width="50"></td>

                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include 'footer.php'; ?>