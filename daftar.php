<?php
session_start();
include 'koneksi.php';

?>
<?php include 'header.php'; ?>
<section class="hero-wrap hero-wrap-2" style="background-image: url('foto/Ilustrasi_Posyandu_Siklus_Hidup.png');" data-stellar-background-ratio="0.5">
	<div class="overlay"></div>
	<div class="container">
		<div class="row no-gutters slider-text align-items-end justify-content-center">
			<div class="col-md-9 ftco-animate mb-5 text-center">
				<p class="breadcrumbs mb-0"><span class="mr-2"><a>Home <i class="fa fa-chevron-right"></i></a></span> <span>Daftar <i class="fa fa-chevron-right"></i></span></p>
				<h2 class="mb-0 bread">Daftar Orang Tua</h2>
			</div>
		</div>
	</div>
</section>
<section id="home-section" class="ftco-section">
	<div class="container mt-4">
		<div class="row justify-content-center">
			<div class="col-md-5">
				<img width="100%" src="foto/loginn.png">
			</div>
			<div class="col-md-7">
				<form method="post" class="form-horizontal">
					<div class="form-group">
						<label class="control-label">NIK</label>
						<input type="number" name="nik" class="form-control" required>
					</div>
					<div class="form-group">
						<label class="control-label">Nama</label>
						<input type="text" name="nama" class="form-control" required>
					</div>
					<div class="form-group">
						<label class="control-label">Jenis Kelamin</label>
						<select name="jeniskelamin" class="form-control" required>
							<option value="">--</option>
							<option value="Laki-laki">Laki-laki</option>
							<option value="Perempuan">Perempuan</option>
						</select>
					</div>
					<div class="form-group">
						<label class="control-label">Username</label>
						<input type="username" name="username" class="form-control" required>
					</div>
					<div class="form-group">
						<label class="control-label">Password</label>
						<input type="password" name="password" class="form-control" required>
					</div>
					<div class="form-group">
						<label class="control-label">Alamat</label>
						<textarea class="form-control" name="alamat" required></textarea>
					</div>
					<div class="form-group">
						<label class="control-label">No HP</label>
						<input type="text" name="nohp" class="form-control" required>
					</div>

					<div class="form-group">
						<button class="btn btn-primary btn-block" name="daftar">Daftar</button>
					</div>
				</form>
			</div>
		</div>
</section>
<?php
if (isset($_POST["daftar"])) {
	$nik = $_POST['nik'];
	$nama = $_POST['nama'];
	$jeniskelamin = $_POST['jeniskelamin'];
	$username = $_POST['username'];
	$password = $_POST['password'];
	$alamat = $_POST['alamat'];
	$nohp = $_POST['nohp'];

	$ambil = $koneksi->query("SELECT * FROM orangtua WHERE username='$username' OR nik='$nik'");
	$yangcocok = $ambil->num_rows;
	if ($yangcocok > 0) {
		echo "<script>alert('Pendaftaran Gagal, username atau NIK sudah ada')</script>";
		echo "<script>location='daftar.php';</script>";
	} else {
		$koneksi->query("INSERT INTO orangtua (nik, nama, jeniskelamin, username, password, alamat, nohp, status) VALUES ('$nik', '$nama', '$jeniskelamin', '$username', '$password', '$alamat', '$nohp', '$status')");
		echo "<script>alert('Pendaftaran Berhasil')</script>";
		echo "<script>location='login.php';</script>";
	}
}
?>
<?php
include 'footer.php';
?>