<?php
$koneksi->query("DELETE FROM anak WHERE idanak='$_GET[id]'") or die(mysqli_error($koneksi));
echo "<script>alert('Data Berhasil Dihapus');</script>";
echo "<script>location='index.php?halaman=anakdaftar';</script>";
