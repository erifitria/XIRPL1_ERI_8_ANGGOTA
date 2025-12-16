<?php 
include 'koneksi.php';
include "header.php";
 ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-10">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3>Data Anggota</h3>
                <a href="tambah.php" class="btn btn-primary">Tambah</a>
            </div>

            <div class="card shadow-sm">
                <table class="table table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Id</th>
                            <th>Nama</th>
                            <th>Alamat</th>
                            <th>Email</th>
                            <th>Profil</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                        <?php
                        $data = mysqli_query($koneksi, "SELECT * FROM anggota");
                        while ($r = mysqli_fetch_array($data)) {
                        ?>
                        <tr>
                            <td><?= $r['id_anggota'] ?></td>
                            <td><?= $r['nama'] ?></td>
                            <td><?= $r['alamat'] ?></td>
                            <td><?= $r['email'] ?></td>

                            <td>
                                <?php if ($r['uploads'] != null && $r['uploads'] != "") { ?>
                                <img src="uploads/<?= $r['uploads']; ?>" width=40%>
                            <?php } else { ?>
                                Tidak ada
                                <?php }
                        }
                                ?> 
                            <td><span class="text-success fw-bold">Aktif</span></td>

                            <td>
                                <a href="edit.php" class="btn btn-warning btn-sm">Edit</a>
                                <a href="hapus.php" class="btn btn-danger btn-sm">Hapus</a>
                            </td>
                        </tr>
                    </tbody>

                </table>
            </div>

        </div>
    </div>
</div>