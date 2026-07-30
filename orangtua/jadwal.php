<?php include 'header.php'; ?>

<section class="hero-wrap hero-wrap-2" style="background-image: url('../foto/Ilustrasi_Posyandu_Siklus_Hidup.png');" data-stellar-background-ratio="0.5">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-end justify-content-center">
            <div class="col-md-9 ftco-animate mb-5 text-center">
                <p class="breadcrumbs mb-0"><span class="mr-2"><a>Home <i class="fa fa-chevron-right"></i></a></span><span>Jadwal Posyandu </span></p>
                <h2 class="mb-0 bread">Jadwal Posyandu</h2>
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
                            <th>Tanggal</th>
                            <th>Posyandu</th>
                            <th>Jam Mulai</th>
                            <th>Jam Selesai</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $result = $koneksi->query("SELECT * FROM jadwal LEFT JOIN posyandu ON jadwal.idposyandu = posyandu.idposyandu order by tanggal desc, idjadwal desc");
                        while ($data = $result->fetch_array()) :
                        ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= strftime('%A, %d %B %Y', strtotime($data['tanggal'])) ?></td>
                                <td><?= $data['judul'] ?></td>
                                <td><?= $data['jammulai'] ?></td>
                                <td><?= $data['jamselesai'] ?></td>
                               
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>