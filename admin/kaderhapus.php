<?php
$id = $_GET['id'];
$koneksi->query("DELETE FROM kader WHERE idkader='$id'") or die(mysqli_error($koneksi));

echo "<script>alert('Data berhasil dihapus');</script>";
echo "<script>location='index.php?halaman=kaderdaftar';</script>";
