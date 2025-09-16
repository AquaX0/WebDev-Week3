<?php
include 'connections.php';

$id = (int) $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) $_POST['id'];
    $sql = "DELETE FROM mahasiswa WHERE ID_mahasiswa=$id";

    if (mysqli_query($conn, $sql)) {
        mysqli_close($conn);
        header("Location: mahasiswa.php"); 
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

$sql = "SELECT * FROM mahasiswa WHERE ID_mahasiswa=$id";
$result = mysqli_query($conn, $sql);
$mahasiswa = mysqli_fetch_assoc($result);

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus Mahasiswa</title>
</head>
<body>
    <h2>Hapus Mahasiswa</h2>

    <form method="POST">
        <input type="hidden" name="id" value="<?= $mahasiswa['ID_mahasiswa'] ?>">
        Apakah Anda yakin ingin menghapus data mahasiswa dengan nama 
        <strong><?= $mahasiswa['nama'] ?></strong>?
        <br><br>
        <button type="submit" name="submit">Hapus</button>
        <a href="mahasiswa.php"><button type="button">Batal</button></a>
    </form>
</body>
</html>
