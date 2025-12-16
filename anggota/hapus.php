<?php
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_fetch_array(mysqli_query($koneksi, "SELECT profil FROM anggota WHERE id_anggota='$id'"));
$nama_foto = $data['profil'];

mysqli_query($koneksi, "DELETE FROM anggota WHERE id_anggota='$id'");

if ($nama_foto && file_exists("uploads/" . $nama_foto)) {
    unlink("uploads/" . $nama_foto);
}
header("location:anggota.php?pesan=hapus_berhasil");
?>