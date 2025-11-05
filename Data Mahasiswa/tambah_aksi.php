<?php
//koneksi database 
include 'koneksi.php';

//menangkap data yang dikirim dari form 
$Kode_mahasiswa = $_POST['Kode_mahasiswa']; 
$Nama = $_POST['Nama']; 
$NIM = $_POST['NIM'];
$jurusan = $_POST['Jurusan']; 
$Alamat = $_POST['Alamat'];

//menginput data ke database 
mysqli_query($koneksi, "INSERT INTO mahasiswa (kode_mahasiswa, nama, nim, jurusan, alamat) VALUES('$Kode_mahasiswa', '$Nama', '$NIM', '$jurusan', '$Alamat')");

//mengalihkan halaman kembali ke index.php 
header("location:index.php"); 

?>