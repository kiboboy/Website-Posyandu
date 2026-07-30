<?php include 'header.php'; ?>
<section class="hero-wrap hero-wrap-2" style="background-image: url('foto/Ilustrasi_Posyandu_Siklus_Hidup.png');" data-stellar-background-ratio="0.5">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-end justify-content-center">
            <div class="col-md-9 ftco-animate mb-5 text-center">
                <p class="breadcrumbs mb-0"><span class="mr-2"><a>Home <i class="fa fa-chevron-right"></i></a></span> <span><a href="product.html">Artikel Detail<i class="fa fa-chevron-right"></i></a></span></p>
                <h2 class="mb-0 bread">Artikel Detail</h2>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section">
    <div class="container">
        <div class="row">
            <?php
            $result = $koneksi->query("SELECT * FROM artikel where idartikel = '$_GET[id]' limit 1");
            while ($pecah = $result->fetch_array()) :
                ?>
                <div class="col-lg-12 mb-5 ftco-animate">
                    <center>
                        <a href="foto/<?= $pecah['foto'] ?>" ]; ?>"><img src="foto/<?= $pecah['foto'] ?>" class="img-fluid" alt="Colorlib Template"></a>
                    </center>
                </div>
                <div class="col-lg-12 product-details pl-md-5 ftco-animate">
                    <h3><b><?php echo $pecah['judul']; ?></b></h3>
                    <ul>
                        <li><?php echo tanggal(date($pecah['tanggal'])); ?></li>
                    </ul>
                    <br>
                    <span style="color: #000;font-size:15pt !important;"><?= $pecah['isi'] ?></span>

                    <br>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>
<?php
include 'footer.php';
?>