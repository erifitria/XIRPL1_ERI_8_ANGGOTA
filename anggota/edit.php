<?php 
include 'koneksi.php';
include 'header.php'; 

$id = $_GET['id'];
$data = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM anggota WHERE id_anggota='$id'"));
?>

<h3>Form Edit Anggota</h3>

<form action="update.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?php echo $data['id_anggota']; ?>">
    <input type="hidden" name="foto_lama" value="<?php echo $data['uploads']; ?>">

    Nama: <br><input type="text" name="nama" value="<?php echo $data['nama']; ?>" required><br><br>
    Alamat: <br><textarea name="alamat" required><?php echo $data['alamat']; ?></textarea><br><br>
    Email: <br><input type="email" name="email" value="<?php echo $data['email']; ?>" required><br><br>

    Profil (Foto Saat Ini): <br>
    <img src="uploads/<?php echo $data['profil']; ?>" width="100"><br>
    Ubah Foto (Kosongkan jika tidak diubah): <br><input type="file" name="profil" accept="image/*"><br><br>
    
    Status Keanggotaan: <br>
    <select name="status_keanggotaan" required>
        <?php $status_saat_ini = $data['status_keanggotaan']; ?>
        <option value="Aktif" <?php if ($status_saat_ini == 'Aktif') echo 'selected'; ?>>Aktif</option>
        <option value="Nonaktif" <?php if ($status_saat_ini == 'Nonaktif') echo 'selected'; ?>>Nonaktif</option>
    </select><br><br>
    
    <button type="submit" class="btn btn-edit">Update</button>
</form>

<?php 
echo '</div></body></html>';
?>