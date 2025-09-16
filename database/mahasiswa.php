<?php
include 'connections.php';

$sql = "SELECT * FROM mahasiswa";
$result = mysqli_query($conn, $sql);

$mahasiswa = [];
if ($result) {
    $mahasiswa = mysqli_fetch_all($result, MYSQLI_ASSOC);
}

mysqLi_close($conn);

?>

<!DOCTYPE html>
<html lang = "en">
<head>
    <meta charset = "UTF-8">
    <meta name = "viewport" content = "width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa</title>
</head>
<body>
    <h1>Daftar Mahasiswa</h1>
    <a href="upload.php">
        <button>Tambah Data</button>
    </a>

    <?php if (count($mahasiswa) > 0) : ?>
    <table border="1" cellpadding="5">
        <thead>
            <tr>
                <th>id</th>
                <th>Nama</th>
                <th>No. Telp</th>
                <th>Email</th>
                <th>Foto</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 1; ?>
            <?php foreach ($mahasiswa as $row) : ?>
            <tr>
                <td><?php echo $i; ?></td>
                <td><?php echo $row['nama']; ?></td>
                <td><?php echo $row['telp']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><img src="Img\<?php echo $row["foto"]; ?>" alt="<?php echo $row["nama"]; ?>" width="100"></td>
                <td> <a href="update.php?id=<?= $row['ID_mahasiswa'] ?>">Edit</a>
                    <a href="delete.php?id=<?= $row['ID_mahasiswa'] ?>">Delete</a></td>
            </tr>
            <?php $i++; ?>
            <?php 
            endforeach; 
            ?>
        </tbody>
    </table>
    <?php else : ?>
        <p>Tidak ada data mahasiswa.</p>
    <?php endif; ?>
</body>
</html>