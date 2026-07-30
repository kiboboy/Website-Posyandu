<?php
$koneksi->query("DELETE FROM orangtua WHERE idorangtua='$_GET[id]'") or die(mysqli_error($koneksi));
echo "<script>alert('Data Berhasil Dihapus');</script>";
echo "<script>location='index.php?halaman=orangtuadaftar';</script>";
