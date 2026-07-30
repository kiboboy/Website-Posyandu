<?php include 'header.php'; ?>

<section class="hero-wrap hero-wrap-2" style="background-image: url('../foto/Ilustrasi_Posyandu_Siklus_Hidup.png');" data-stellar-background-ratio="0.5">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-end justify-content-center">
            <div class="col-md-9 ftco-animate mb-5 text-center">
                <p class="breadcrumbs mb-0"><span class="mr-2"><a>Home <i class="fa fa-chevron-right"></i></a></span><span>Data Anak </span></p>
                <h2 class="mb-0 bread">Data Anak</h2>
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
                    <table class="table table-bordered" id="table">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th>No</th>
                                <th>Nama Anak</th>
                                <th>Tempat Lahir</th>
                                <th>Tanggal Lahir</th>
                                <th>Jenis Kelamin</th>
                                <th>Nama Orangtua</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $idorangtua = $_SESSION["pengguna"]['idorangtua'];

                            $result = $koneksi->query("SELECT anak.*, orangtua.nama AS nama_ortu FROM anak 
                                                  JOIN orangtua ON anak.idorangtua = orangtua.idorangtua 
                                                  WHERE anak.idorangtua = '$idorangtua'
                                                  ORDER BY anak.idanak DESC");
                            while ($data = $result->fetch_array()) :
                            ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $data['nama']; ?></td>
                                    <td><?= $data['tempatlahir']; ?></td>
                                    <td><?= $data['tanggallahir']; ?></td>
                                    <td><?= $data['jeniskelamin']; ?></td>
                                    <td><?= $data['nama_ortu']; ?></td>
                                    <td>
                                        <a class="btn btn-success m-1" href="perkembangan.php?id=<?php echo $data['idanak']; ?>">Lihat Perkembangan</a>
                                        <a class="btn btn-success m-1" href="anakcetak.php?idanak=<?php echo $data['idanak']; ?>">Cetak</a>

                                    </td>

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