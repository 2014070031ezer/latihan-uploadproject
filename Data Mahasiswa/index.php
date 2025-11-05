<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<a href="tambah.php">+ TAMBAH DATA</a>
<br/>
<br/>
<table border="1">
    <tr>
        <th>Kode_mahasiswa</th>
        <th>Nama</th>
        <th>NIM</th>
        <th>Jurusan</th>
        <th>Alamat</th>
        <th>OPSI</th>
    </tr>
        <?php
        include 'koneksi.php';
        $no = 1;
        $data = mysqli_query($koneksi,"SELECT * from mahasiswa");
        while($d = mysqli_fetch_array($data)){
            ?>
            <tr>
                <td><?php echo $d['Kode_mahasiswa']; ?></td>
                <td><?php echo $d['Nama']; ?></td>
                <td><?php echo $d['NIM']; ?></td>
                <td><?php echo $d['Jurusan']; ?></td>
                <td><?php echo $d['Alamat']; ?></td>
                <td>
                    <a href="update.php?id=<?php echo $d['Kode_mahasiswa']; ?>">UPDATE</a>
                    <a href="delete.php?id=<?php echo $d['Kode_mahasiswa']; ?>">DELETE</a>
                </td>
            </tr>
            <?php
        }
        ?>  
</body>
</html>