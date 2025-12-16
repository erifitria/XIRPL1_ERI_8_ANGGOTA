<?php
include 'koneksi.php';

$id = $_POST['id'];
$nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
$alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
$email = mysqli_real_escape_string($koneksi, $_POST['email']);
$status = mysqli_real_escape_string($koneksi, $_POST['status_keanggotaan']);
$foto_lama = $_POST['foto_lama'];
$nama_foto = $foto_lama;

if (isset($_FILES['profil']) && $_FILES['profil']['error'] === 0) {
    $file_name = $_FILES['profil']['name'];
    $tmp_name = $_FILES['profil']['tmp_name'];
    $target_dir = 'uploads/'; 
    $target_file = $target_dir . basename($file_name);
    
    if (move_uploaded_file($tmp_name, $target_file)) {
        if ($foto_lama && file_exists("uploads/" . $foto_lama)) {
            unlink("uploads/" . $foto_lama);
        }
        $nama_foto = $file_name;
    }
}

$query = "UPDATE anggota SET 
          nama='$nama', 
          alamat='$alamat', 
          email='$email', 
          profil='$nama_foto', 
          status_keanggotaan='$status' 
          WHERE id_anggota='$id'";

if (mysqli_query($koneksi, $query)) {
    header("location:anggota.php?pesan=update_berhasil");
} else {
    echo "Gagal mengupdate data: " . mysqli_error($koneksi);
}
?>