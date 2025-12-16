<?php 
include 'header.php'; 
include 'koneksi.php';
?>

<h3>Form Tambah Anggota</h3>

<form action="tambah_aksi.php" method="POST" enctype="multipart/form-data">
    Nama: <br><input type="text" name="nama" required><br><br>
    Alamat: <br><input type="textarea" name="alamat" required></textarea><br><br>
    Email: <br><input type="email" name="email" required><br><br>
    Profil (Foto): <br><input type="file" name="profil" accept="image/*" required><br><br>
    Status Keanggotaan: <br>
    <select name="status_keanggotaan" required>
        <option value="Aktif">Aktif</option>
        <option value="Nonaktif">Nonaktif</option>
    </select><br><br>   
    <button type="submit" class="btn btn-tambah">Simpan</button>
</form>