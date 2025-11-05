<?php
include 'koneksi.php';

if(isset($_POST['register'])){
    $username = $_POST['username'];
    $nama = $_POST['nama_lengkap'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Cek apakah username sudah ada
    $check = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
    if(mysqli_num_rows($check) > 0){
        echo "<script>alert('Username sudah digunakan! Silakan pilih username lain.');</script>";
    } else {
        $query = "INSERT INTO users (username, password, nama_lengkap)
                  VALUES ('$username', '$password', '$nama')";
        $result = mysqli_query($koneksi, $query);

        if ($result){
            echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location='login.php';</script>";
        } else {
            echo "Gagal mendaftar! " . mysqli_error($koneksi);
        }
    }
}
?>


<!--AREA INTERFACE - FRONT END--> 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Registrasi</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>
<div class="container">
    <h2>Form Registrasi</h2> 
    <form method="POST"> 
        <table> 
            <tr> 
                <td><label for="username">Masukkan Username</label></td> 
                <td>:</td> 
                <td><input type="text" name="username" placeholder="Username" required></td>
            </tr>  
            <tr> 
                <td><label for="password">Masukkan Password</label></td>
                <td>:</td>  
                <td><input type="password" name="password" placeholder="Password" required></td>
            </tr>
            <tr> 
                <td><label for="nama_lengkap">Masukkan Nama</label></td>
                <td>:</td> 
                <td><input type="text" name="nama_lengkap" placeholder="Nama lengkap" required></td>
            </tr>  
            <tr>
                <td colspan="3" style="text-align:center;">
                    <button type="submit" name="register">Register</button>
                </td> 
            </tr>
        </table>
    </form>
    <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
</div>
</body>
</html>
