<?php
include 'koneksi.php';

if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $npm = mysqli_real_escape_string($conn, $_POST['npm']);
    mysqli_query($conn, "INSERT INTO mahasiswa (nama, npm) VALUES ('$nama', '$npm')");
    header("Location: index.php");
    exit();
}

if (isset($_POST['hapus'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    mysqli_query($conn, "DELETE FROM mahasiswa WHERE id='$id'");
    header("Location: index.php");
    exit();

}

    $data = mysqli_query($conn, "SELECT * FROM mahasiswa ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head><title>CRUD Mahasiswa</title></head>
<body>
<h2>Data Mahasiswa</h2>

<form method="POST">
    Nama: <input type="text" name="nama" required>
    NPM: <input type="text" name="npm" required>
    <button type="submit" name="tambah">Tambah</button>
</form>
<br>

<table border="0" cellpadding="5">
    <tr><th>No</th><th>Nama</th><th>NPM</th><th>Aksi</th></tr>
    <?php $no=1; while($row = mysqli_fetch_assoc($data)): ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($row['nama']) ?></td>
        <td><?= htmlspecialchars($row['npm']) ?></td>
        <td><a href="?hapus=<?= $row['id'] ?>" onclick="return confirm('Hapus?')">Hapus</a></td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>