<div class="d-sm-flex align-items-center justify-content-between mb-4">
	<a href="index.php?halaman=artikeltambah" class="btn btn-sm btn-primary shadow-sm float-right pull-right"><i class="fas fa-plus fa-sm text-white-50"></i> Tambah Artikel</a>
</div>
<div class="row">
	<div class="col-md-12 mb-4">
		<div class="card shadow mb-4">
			<div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
				<h6 class="m-0 font-weight-bold text-primary">Data Artikel</h6>
			</div>
			<div class="card-body">
				<table class="table table-bordered" id="table">
					<thead class="bg-primary text-white">
						<tr>
							<th>No</th>
							<th>Tanggal</th>
							<th>Judul</th>
							<th>Foto</th>
							<th>Aksi</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$no = 1;
						$result = $koneksi->query("SELECT * FROM artikel order by tanggal desc, idartikel desc");
						while ($data = $result->fetch_array()) :
						?>
							<tr>
								<td><?= $no++ ?></td>
								<td><?= $data['tanggal'] ?></td>
								<td><?= $data['judul'] ?>
								</td>
								<td><img src="../foto/<?= $data['foto'] ?>" width="150px" style="border-radius:10px"></td>
								<td>
									<a class="btn btn-primary m-1" href="index.php?halaman=artikeledit&id=<?php echo $data['idartikel']; ?>">Edit</a>
									<a class="btn btn-danger m-1" onclick="return confirm('Apakah anda yakin ingin menghapus data ini ?')" href="index.php?halaman=artikelhapus&id=<?php echo $data['idartikel']; ?>">Hapus</a>
								</td>
							</tr>
						<?php endwhile; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>