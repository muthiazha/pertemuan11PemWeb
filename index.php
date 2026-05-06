<?php
include 'koneksi.php';

$is_edit = false;
$edit_nama = '';
$edit_npm = '';
$edit_id = '';

if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $npm = mysqli_real_escape_string($conn, $_POST['npm']);
    mysqli_query($conn, "INSERT INTO mahasiswa (nama, npm) VALUES ('$nama', '$npm')");
    header("Location: index.php");
    exit();
}

if (isset($_POST['update'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $npm = mysqli_real_escape_string($conn, $_POST['npm']);
    
    // Menjalankan query UPDATE
    mysqli_query($conn, "UPDATE mahasiswa SET nama='$nama', npm='$npm' WHERE id='$id'");
    header("Location: index.php");
    exit();
}

if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($conn, $_GET['hapus']);
    mysqli_query($conn, "DELETE FROM mahasiswa WHERE id='$id'");
    header("Location: index.php");
    exit();
}

if (isset($_GET['edit'])) {
    $is_edit = true; // Set mode form menjadi mode edit[cite: 2]
    $id = mysqli_real_escape_string($conn, $_GET['edit']);
    
    // Ambil data mahasiswa berdasarkan ID[cite: 2]
    $result = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id='$id'");
    if ($row = mysqli_fetch_assoc($result)) {
        // Isi variabel dengan data lama untuk ditampilkan di form
        $edit_nama = $row['nama'];
        $edit_npm = $row['npm'];
        $edit_id = $row['id'];
    }
}

$data = mysqli_query($conn, "SELECT * FROM mahasiswa ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head><title>CRUD Mahasiswa</title></head>
<body>
<h2>Data Mahasiswa</h2>

<!-- FORM TAMBAH / EDIT[cite: 2] -->
<form method="POST">
    <!-- Input hidden untuk menyimpan ID saat mengupdate data[cite: 2] -->
    <input type="hidden" name="id" value="<?= htmlspecialchars($edit_id) ?>">
    
    <!-- Field akan terisi otomatis jika sedang dalam mode edit[cite: 2] -->
    Nama: <input type="text" name="nama" value="<?= htmlspecialchars($edit_nama) ?>" required>
    NPM: <input type="text" name="npm" value="<?= htmlspecialchars($edit_npm) ?>" required>
    
    <!-- Ubah tombol berdasarkan mode form[cite: 2] -->
    <?php if ($is_edit): ?>
        <button type="submit" name="update">Update</button>
    <?php else: ?>
        <button type="submit" name="tambah">Tambah</button>
    <?php endif; ?>
</form>
<br>

<table border="1" cellpadding="5">
    <tr><th>No</th><th>Nama</th><th>NPM</th><th>Aksi</th></tr>
    <?php $no=1; while($row = mysqli_fetch_assoc($data)): ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($row['nama']) ?></td>
        <td><?= htmlspecialchars($row['npm']) ?></td>
        <td>
            <!-- Tambahan link Edit di samping link Hapus[cite: 2] -->
            <a href="?edit=<?= $row['id'] ?>">Edit</a> 
            <a href="?hapus=<?= $row['id'] ?>" onclick="return confirm('Hapus?')">Hapus</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>