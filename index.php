<?php
session_start();
include 'koneksi.php';
?>

<?php include 'header.php'; ?>
<style>
	.hero-wrap .slider-text h1 span {
		color: #11009E !important;
		text-shadow: 2px 2px #ff0000;
	}
</style>
<div class="hero-wrap" style="background-image: url('foto/Ilustrasi_Posyandu_Siklus_Hidup.png');" data-stellar-background-ratio="0.5">
	<div class="overlay"></div>
	<div class="container">
		<div class="row no-gutters slider-text align-items-center justify-content-center">
			<div class="col-md-8 ftco-animate d-flex align-items-end">
				<div class="text w-100 text-center">
					<h1 class="mb-4"><span>Selamat Datang</span> <span>di Posyandu </span></h1>
				</div>
			</div>
		</div>
	</div>
</div>

<section class="ftco-intro">
	<div class="container">
		<div class="row no-gutters">
			<div class="col-md-4 d-flex">
				<div class="intro d-lg-flex w-100 ftco-animate">
					<div class="text">
						<h2>Pelayanan Kesehatan</h2>
						<p>Kami menyediakan layanan kesehatan ibu dan anak dengan tenaga medis profesional.</p>
					</div>
				</div>
			</div>
			<div class="col-md-4 d-flex">
				<div class="intro color-1 d-lg-flex w-100 ftco-animate">

					<div class="text">
						<h2>Imunisasi & Gizi</h2>
						<p>Kami mendukung tumbuh kembang anak dengan imunisasi dan pemantauan gizi secara rutin.</p>
					</div>
				</div>
			</div>
			<div class="col-md-4 d-flex">
				<div class="intro color-2 d-lg-flex w-100 ftco-animate">

					<div class="text">
						<h2>Konsultasi Kesehatan</h2>
						<p>Dapatkan konsultasi gratis mengenai kesehatan ibu dan anak dengan ahli medis kami.</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="ftco-section ftco-no-pb">
	<div class="container">
		<div class="row">
			<div class="col-md-6 img img-3 d-flex justify-content-center align-items-center">
				<img src="foto/posyandu_kegiatan.jpg" width="100%" style="border-radius: 10px">
			</div>
			<div class="col-md-6 wrap-about pl-md-5 ftco-animate py-5">
				<div class="heading-section">
					<h3 class="mt-4"><b>Bersama Mewujudkan Kesehatan Keluarga</b></h3>
					<p>Posyandu hadir untuk memberikan pelayanan kesehatan bagi ibu dan anak secara gratis.</p>
					<p>Ikuti jadwal pemeriksaan rutin untuk memastikan kesehatan keluarga Anda tetap terjaga.</p>
				</div>
			</div>
		</div>
	</div>
</section>

<?php
include 'footer.php';
?>