<?php include 'header.php'; ?>
<section class="hero-wrap hero-wrap-2" style="background-image: url('../foto/Ilustrasi_Posyandu_Siklus_Hidup.png');" data-stellar-background-ratio="0.5">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-end justify-content-center">
            <div class="col-md-9 ftco-animate mb-5 text-center">
                <p class="breadcrumbs mb-0"><span class="mr-2"><a>Home <i class="fa fa-chevron-right"></i></a></span> <span><a href="product.html">Artikel <i class="fa fa-chevron-right"></i></a></span></p>
                <h2 class="mb-0 bread">Artikel</h2>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section">
    <div class="container">
        <div class="row justify-content-center pb-5">
            <div class="col-md-7 heading-section text-center ftco-animate">
                <span class="subheading">Artikel</span>
                <h2>Artikel</h2>
            </div>
        </div>
        <div class="row">
            <?php
            function potong($string, $word_limit)
            {
                $words = explode(" ", $string);
                return implode(" ", array_splice($words, 0, $word_limit));
            }
            if (isset($_POST["cari"])) {
                $result = $koneksi->query("SELECT * FROM artikel where judul like '%$_POST[keyword]%' order by tanggal desc, idartikel desc");
            } else {
                $result = $koneksi->query("SELECT * FROM artikel order by tanggal desc, idartikel desc");
            }
            while ($pecah = $result->fetch_array()) :
            ?>
                <div class="col-md-12 d-flex">
                    <div class="product ftco-animate">
                        <div class="img d-flex align-items-center justify-content-center" style="background-image: url(../foto/<?= $pecah['foto'] ?>);">
                            <div class="desc">
                                <p class="meta-prod d-flex">
                                    <a href="artikeldetail.php?id=<?php echo $pecah['idartikel']; ?>" class="d-flex align-items-center justify-content-center"><span class="flaticon-visibility"></span></a>
                                </p>
                            </div>
                        </div>
                        <div class="text text-center">
                            <h2><?php echo $pecah['judul']; ?></h2>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>
<?php
include 'footer.php';
?>