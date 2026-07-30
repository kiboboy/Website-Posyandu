
<?php
$koneksi->query("DELETE FROM kegiatan WHERE idkegiatan='$_GET[id]'");

echo "<script>alert('Data Berhasil Di Hapus');</script>";
echo "<script>location='index.php?halaman=kegiatandaftar';</script>";

?>