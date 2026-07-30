<div class="row">
	<div class="col-md-12 mb-4">
		<div class="card shadow mb-4">
			<div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
				<h6 class="m-0 font-weight-bold text-primary">Data Member</h6>
			</div>
			<div class="card-body">
				<table class="table table-bordered" id="table">
					<thead class="bg-primary text-white">
						<tr>
							<th>No</th>
							<th>Nama</th>
							<th>Email</th>
							<th>Telepon</th>
							<th>Alamat</th>
							<th>Status Membership</th>
							<th>Aksi</th>
						</tr>
					</thead>
					<tbody>
						<?php $nomor = 1; ?>
						<?php
						// Gabungkan tabel pengguna dengan tabel membership
						$ambil = $koneksi->query("
                            SELECT pengguna.*, 
                            IFNULL(membership.status, 'Belum Terdaftar') AS status_membership
                            FROM pengguna
                            LEFT JOIN membership ON pengguna.id = membership.idpengguna
                            WHERE pengguna.level = 'Pelanggan'
                        ");
						?>
						<?php while ($pecah = $ambil->fetch_assoc()) { ?>
							<tr>
								<td><?php echo $nomor; ?></td>
								<td><?php echo $pecah['nama'] ?></td>
								<td><?php echo $pecah['email'] ?></td>
								<td><?php echo $pecah['telepon'] ?></td>
								<td><?php echo $pecah['alamat'] ?></td>
								<td>
									<?php if ($pecah['status_membership'] == 'Diterima') { ?>
										Membership
									<?php } else { ?>
										Bukan Membership
									<?php } ?>
								</td>
								<td>
									<a href="index.php?halaman=hapuspengguna&id=<?php echo $pecah['id'] ?>" class="btn btn-danger" onclick="return confirm('Apakah Anda Yakin Ingin Menghapus Data ?')">Hapus</a>
								</td>
							</tr>
							<?php $nomor++; ?>
						<?php } ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>