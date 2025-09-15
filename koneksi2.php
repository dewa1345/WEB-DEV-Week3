<?php
include "koneksi.php";

$sql = "SELECT * FROM pengguna";
$result = mysqli_query($conn, $sql);

$pengguna = [];
if ($result) {
    $pengguna = mysqli_fetch_all($result, MYSQLI_ASSOC);
}

mysqli_close($conn);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <style>
    table, th, td {
  border: 1px solid black;
}
    </style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anime List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</head>
<body>
    <h1>Anime List</h1>
    <a href="koneksi_tambah.php">Tambah Data Anime
    <button> tambah data</button>
    </a>

    <?php if (count($pengguna) > 0): ?>
        <?php endif; ?>

    <table class="table table-bordered" cellpadding="10" cellspacing="0">
        <thead>
        <tr>
            <th>id</th>
            <th>namaAnime</th>
            <th>genreAnime</th>
            <th>gambarAnime </th>
            <th>ratingAnime</th>
            <th>ubah data</th>
        </tr>
        </thread>



    
   <?php foreach ($pengguna as $row): ?>
    <tr>
        <td> <?php echo $row["id"]; ?> </td>
        <td> <?php echo $row["namaAnime"]; ?> </td>
        <td> <?php echo $row["genreAnime"]; ?> </td>
        <td> <img src="img/<?php echo $row["gambarAnime"]; ?>" alt="" width="150" height="150"> </td>
        <td> <?php echo $row["ratingAnime"]; ?> </td>
        <td><a href="update.php?id=<?php echo $row["id"]; ?>" class="btn btn-success"> Update </a>
            <a href="delete.php?id=<?php echo $row["id"]; ?>" class="btn btn-danger">  Hapus</a>
        </td> 
    </tr>
    <?php endforeach; ?>
    
</body>
</html>