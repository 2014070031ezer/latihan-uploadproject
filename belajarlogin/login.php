<?php 
// AREA PHP - BACK END
session_start();
include 'koneksi.php'; 

if(isset($_POST['login'])){ 
    $username = $_POST['username']; 
    $password = $_POST['password']; 

    $query = "SELECT * FROM users WHERE username='$username'"; 
    $result = mysqli_query($koneksi, $query); 
    $user = mysqli_fetch_assoc($result); 

    // Jika username ditemukan dan password benar
    if($user && password_verify($password, $user['password'])){ 
        $_SESSION['username'] = $user['username'];
        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];

        // Redirect ke halaman home.php
        header("Location: home.php");
        exit; // hentikan eksekusi setelah redirect
    } else {
        echo "<script>alert('Username atau password salah!');</script>";
    }
}
?> 

<!-- AREA INTERFACE - FRONT END --> 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>
<div class="container">
    <h2>Login</h2> 
    <form method="POST"> 
        <fieldset>
            <input type="text" name="username" placeholder="Username" required>
            <br> 
            <input type="password" name="password" placeholder="Password" required>
            <br> 
            <button type="submit" name="login">Login</button> 
        </fieldset>
    </form>
    <div class="tombol"> 
        <p>Belum punya akun? 
            <a href="register.php">Daftar di sini</a> 
        </p>
    </div>
</div>  
</body>
</html>
