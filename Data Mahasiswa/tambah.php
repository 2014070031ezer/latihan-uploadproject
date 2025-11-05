<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form method="post" action="tambah_aksi.php"> 
        <fieldset> 
            <legend> <h2>Form Mahasiswa </h2> </legend> 
                <table> 
                    <tr> 
                        <td> Kode mahasiswa </td> 
                        <td><input type="text" name="Kode_mahasiswa"></td> 
                    </tr>
                    <tr> 
                        <td> Nama </td> 
                        <td> <input type="text" name="Nama"> </td> 
                    </tr>
                    <tr> 
                        <td> NIM </td> 
                        <td><input type="text" name="NIM"></td> 
                    </tr>
                    <tr> 
                        <td> Jurusan </td> 
                        <td><input type="text" name="Jurusan"></td> 
                    </tr>
                    <tr> 
                        <td> Alamat </td> 
                        <td><input type="text" name="Alamat"></td> 
                    </tr>
                        <td><input type="Submit" value="submit"></td> 
                </table>
        </fieldset>  
    </form>  
<a href="index.php"> KEMBALI</a>  
</body>
</html>