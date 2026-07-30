<?php
$koneksi->query("DELETE FROM imunisasi WHERE idimunisasi='$_GET[id]'") or die(mysqli_error($koneksi));
echo "<script>alert('Data Berhasil Dihapus');</script>";
echo "<script>location='index.php?halaman=imunisasidaftar';</script>";
