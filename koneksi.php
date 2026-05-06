<?php
$conn = mysqli_connect("localhost", "root", "", "praktikum_crud");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>