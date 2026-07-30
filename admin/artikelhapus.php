
<?php
$koneksi->query("DELETE FROM artikel WHERE idartikel='$_GET[id]'");

echo "<script>alert('artikel Berhasil Di Hapus');</script>";
echo "<script>location='index.php?halaman=artikeldaftar';</script>";

?>