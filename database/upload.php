<?php
include 'connections.php';

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $telp = $_POST['telp'];
    $email = $_POST['email'];

    $foto = $_FILES['foto']['name'];
    $temp = $_FILES['foto']['tmp_name'];
    $folder = "Img/" . $foto;

    move_uploaded_file($temp, $folder);

    $sql = "INSERT INTO mahasiswa (nama, telp, email, foto) 
            VALUES ('$nama', '$telp', '$email', '$foto')";

    if (mysqli_query($conn, $sql)) {
        mysqli_close($conn);
        header("Location: mahasiswa.php"); // redirect setelah sukses
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa</title>
</head>
<body>
    <h2>Tambah Mahasiswa</h2>

    <form method="POST" enctype="multipart/form-data">
        Nama: <input type="text" name="nama" required><br><br>
        No. Telp: <input type="text" name="telp" required><br><br>
        Email: <input type="email" name="email" required><br><br>
        Foto: <input type="file" name="foto" required><br><br>
        <button type="submit" name="submit">Simpan</button>
        <a href="mahasiswa.php"><button type="button">Kembali</button></a>
    </form>
</body>
</html>
