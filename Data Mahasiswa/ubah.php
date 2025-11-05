<?php 
// koneksi database
include 'koneksi.php';

// menangkap data yang dikirim dari form
$Kode_mahasiswa = $_POST['Kode_mahasiswa'];
$Nama = $_POST['Nama'];
$NIM = $_POST['NIM'];
$Jurusan = $_POST['Jurusan'];
$Alamat = $_POST['Alamat'];

// update data ke database
mysqli_query($koneksi,"UPDATE mahasiswa SET Kode_mahasiswa='$Kode_mahasiswa', 
Nama='$Nama', NIM='$NIM', Jurusan='$Jurusan', Alamat='$Alamat' WHERE Kode_mahasiswa='$Kode_mahasiswa'");

// mengalihkan halaman kembali ke index.php
header("location:index.php");
?>