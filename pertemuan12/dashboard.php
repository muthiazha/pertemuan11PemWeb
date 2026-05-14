<?php
session_start();

if (!isset($_SESSION['nama'])) {
    header("Location: auth.php");
    exit();
}

require 'koneksi.php';

if (isset($_GET['hapus']) && $_SESSION['nama'] === 'admin') {
    $id = mysqli_real_escape_string($conn, $_GET['hapus']);
    $conn->query("DELETE FROM users WHERE id='$id'");
    header("Location: dashboard.php");
    exit();
}

$users = null;
if ($_SESSION['nama'] === 'admin') {
    $users = $conn->query("SELECT * FROM users");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>
    <h2>Selamat Datang, <?= htmlspecialchars($_SESSION['nama']) ?>!</h2>
    <a href="logout.php"><button>Logout</button></a>

    <?php if ($_SESSION['nama'] === 'admin'): ?>
        <h3>Menu Admin: Kelola Pengguna</h3>
        <table border="1" cellpadding="5">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Aksi</th>
            </tr>
            <?php while ($row = $users->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['nama']) ?></td>
                <td>
                    <a href="edit.php?id=<?= $row['id'] ?>"><button>Edit</button></a>
                    <a href="?hapus=<?= $row['id'] ?>" onclick="return confirm('Hapus user ini?')"><button>Hapus</button></a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    <?php endif; ?>
</body>
</html>