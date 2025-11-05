<?php 
//koneksi database
include 'koneksi.php';

//menangkap data id yang dikirim dari url 
$Kode_mahasiswa = $_GET['id']; 

//menghapus data dari database 
mysqli_query($koneksi, "DELETE FROM mahasiswa WHERE Kode_mahasiswa='$Kode_mahasiswa'"); 

//mengalihkan halaman kembali ke index.php 
header("location:index.php"); 

?> 