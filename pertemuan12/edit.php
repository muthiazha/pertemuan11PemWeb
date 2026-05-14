<?php
session_start();

if (!isset($_SESSION['nama']) || $_SESSION['nama'] !== 'admin' || !isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

require 'koneksi.php';

$id = mysqli_real_escape_string($conn, $_GET['id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_baru = trim($_POST['nama']);
    $password_baru = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $stmt = $conn->prepare("UPDATE users SET nama=?, password=? WHERE id=?");
    $stmt->bind_param("ssi", $nama_baru, $password_baru, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: dashboard.php");
    exit();
}

$result = $conn->query("SELECT * FROM users WHERE id='$id'");
$user = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Pengguna</title>
</head>
<body>
    <h2>Edit Data Pengguna</h2>
    <form method="POST">
        <label>Nama Pengguna</label><br>
        <input type="text" name="nama" value="<?= htmlspecialchars($user['nama']) ?>" required><br><br>
        <label>Password Baru</label><br>
        <input type="password" name="password" placeholder="Masukkan password baru" required><br><br>
        <button type="submit">Simpan Perubahan</button>
    </form>
    <br>
    <a href="dashboard.php"><button>Batal</button></a>
</body>
</html>