<?php
include 'connections.php';

$id = (int) $_GET['id'];
$sql = "SELECT * FROM mahasiswa WHERE ID_mahasiswa = $id";
$result = mysqli_query($conn, $sql);

$mahasiswa = null;
if ($result && mysqli_num_rows($result) > 0) {
    $mahasiswa = mysqli_fetch_assoc($result);
} else {
    die("Data tidak ditemukan!");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = $_POST['nama'];
    $telp  = $_POST['telp'];
    $email = $_POST['email'];

    if (!empty($_FILES['foto']['name'])) {
        $foto = $_FILES['foto']['name'];
        $target = "Img/" . basename($foto);
        move_uploaded_file($_FILES['foto']['tmp_name'], $target);

        $update_sql = "UPDATE mahasiswa 
                    SET nama='$nama', telp='$telp', email='$email', foto='$foto' 
                    WHERE ID_mahasiswa=$id";
    } else {
        $update_sql = "UPDATE mahasiswa 
                    SET nama='$nama', telp='$telp', email='$email' 
                    WHERE ID_mahasiswa=$id";
    }

    if (mysqli_query($conn, $update_sql)) {
        header("Location: mahasiswa.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa</title>
</head>
<body>
    <h2>Edit Mahasiswa</h2>

    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $mahasiswa['ID_mahasiswa'] ?>">
        Nama: <input type="text" name="nama" value="<?= $mahasiswa['nama'] ?>" required><br><br>
        No. Telp: <input type="text" name="telp" value="<?= $mahasiswa['telp'] ?>" required><br><br>
        Email: <input type="email" name="email" value="<?= $mahasiswa['email'] ?>" required><br><br>
        Foto: <input type="file" name="foto"><br><br>
        <button type="submit" name="submit">Update</button>
    </form>
</body>
</html>
