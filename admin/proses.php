<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}
require_once '../config/koneksi.php';

// Hapus Produk
if (isset($_GET['hapus_produk'])) {
    $id = $_GET['hapus_produk'];
    $data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT gambar FROM produk WHERE id=$id"));
    unlink('../uploads/' . $data['gambar']);
    mysqli_query($koneksi, "DELETE FROM produk WHERE id=$id");
    header('Location: produk.php');
    exit;
}

// Hapus Galeri
if (isset($_GET['hapus_galeri'])) {
    $id = $_GET['hapus_galeri'];
    $data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT gambar FROM galeri WHERE id=$id"));
    unlink('../uploads/' . $data['gambar']);
    mysqli_query($koneksi, "DELETE FROM galeri WHERE id=$id");
    header('Location: galeri.php');
    exit;
}
?>