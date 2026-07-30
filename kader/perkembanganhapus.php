<?php
$koneksi->query("DELETE FROM perkembangan WHERE idperkembangan='$_GET[id]'") or die(mysqli_error($koneksi));
echo "<script>alert('Data Berhasil Dihapus');</script>";
echo "<script>location='index.php?halaman=perkembangandaftar&idanak=$_GET[idanak]';</script>";
