<!DOCTYPE html>
<html>
<head>
    <title>Update Form Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Update Form Mahasiswa</h2>
<br/>
<a href="index.php">KEMBALI</a>
<br>
<br>
<h3>Edit Data Mahasiswa</h3>

<?php
include 'koneksi.php';
$Kode_mahasiswa = $_GET['id'];
$data = mysqli_query($koneksi,"select * from mahasiswa where Kode_mahasiswa='$Kode_mahasiswa'");
if($d = mysqli_fetch_array($data)){
    ?>
    <form method="post" action="ubah.php">
        <table>
            <tr>
                <td>Kode Mahasiswa</td>
                <td>
                    <input type="text" name="Kode_mahasiswa" value="<?php echo $d['Kode_mahasiswa']; ?>">
                </td>
            </tr>
            <tr>
                <td>Nama</td>
                <td><input type="text" name="Nama" value="<?php echo $d['Nama']; ?>"></td>
            </tr>
            <tr>
                <td>NIM</td>
                <td><input type="text" name="NIM" value="<?php echo $d['NIM']; ?>"></td>
            </tr>
            <tr>
                <td>Jurusan</td>
                <td><input type="text" name="Jurusan" value="<?php echo $d['Jurusan']; ?>"></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td><input type="text" name="Alamat" value="<?php echo $d['Alamat']; ?>"></td>
            </tr>
            <tr>
                <td>
                    <input type="submit" value="SIMPAN">
                    <input type="hidden" name="Kode_mahasiswa" value="<?php echo $d['Kode_mahasiswa']; ?>"> 
                </td>
            </tr>
        </table>
    </form>
    <?php
}
?>

</body>
</html>