
<?php
$koneksi->query("DELETE FROM jadwal WHERE idjadwal='$_GET[id]'");

echo "<script>alert('Data Berhasil Di Hapus');</script>";
echo "<script>location='index.php?halaman=jadwaldaftar';</script>";

?>