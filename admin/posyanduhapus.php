
<?php
$koneksi->query("DELETE FROM posyandu WHERE idposyandu='$_GET[id]'");

echo "<script>alert('Data Berhasil Di Hapus');</script>";
echo "<script>location='index.php?halaman=posyandudaftar';</script>";

?>