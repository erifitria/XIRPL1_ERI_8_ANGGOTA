<?php
include 'koneksi.php';

$nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
$alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
$email = mysqli_real_escape_string($koneksi, $_POST['email']);
$status = mysqli_real_escape_string($koneksi, $_POST['status_keanggotaan']);

$nama_foto = null;
if (isset($_FILES['uploads']) && $_FILES['profil']['error'] === 0) {
    $file_name = $_FILES['profil']['name'];
    $tmp_name = $_FILES['profil']['tmp_name'];
    $target_dir = 'uploads/'; 
    $target_file = $target_dir . basename($file_name);
    
    if (move_uploaded_file($tmp_name, $target_file)) {
        $nama_foto = $file_name;
    }
}

$query = "INSERT INTO anggota (nama, alamat, email, profil, status_keanggotaan) 
          VALUES ('$nama', '$alamat', '$email', '$nama_foto', '$status')";

if (mysqli_query($koneksi, $query)) {
    header("location:anggota.php?pesan=input_berhasil");
} else {
    echo "Gagal menyimpan data: " . mysqli_error($koneksi);
}
?>