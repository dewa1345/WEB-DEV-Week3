<?php
include "koneksi.php";

if (isset($_POST["Submit"])) {   // match button name
    $namaAnime = $_POST["namaAnime"];
    $genreAnime     = $_POST["genreAnime"];
    $gambarAnime   = $_FILES["gambarAnime"]["name"];
    $ratingAnime    = $_POST["ratingAnime"];
    $tmp     = $_FILES["gambarAnime"]["tmp_name"];

    $folder = "img/";  // make sure folder exists inside your project

    if (move_uploaded_file($tmp, $folder . $gambarAnime)) {
        $sql = "INSERT INTO pengguna (namaAnime, genreAnime, gambarAnime, ratingAnime)
                VALUES ('$namaAnime','$genreAnime','$gambarAnime','$ratingAnime')";

        if (mysqli_query($conn, $sql)) {
            $last_id = mysqli_insert_id($conn); // get the new auto increment id
            echo "Data berhasil disimpan dengan ID: $last_id <a href='koneksi2.php'>Lihat Data</a>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "Upload gambar gagal!";
    }
}
?>  

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Anime</title>
</head>
<body>
    <h2>Tambah Anime</h2>

    <form method="POST" enctype="multipart/form-data">
        Nama    : <input type="text" name="namaAnime" required><br><br>
        genreAnime : <input type="text" name="genreAnime" required><br><br>    
        gambarAnime    : <input type="file" name="gambarAnime"><br><br>
        ratingAnime : <input type="text" name="ratingAnime" required><br><br>
        <button type="submit" name="Submit">Simpan</button>
    </form>
</body>
</html>