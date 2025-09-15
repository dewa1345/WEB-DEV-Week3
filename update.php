<?php include "koneksi.php"; ?>


  <?php
    // accept id from GET (initial link) or from POST (form submission)
    if (isset($_GET['id'])) {
        $id = intval($_GET['id']);
    } elseif (isset($_GET['id_new'])) {
        $id = intval($_GET['id_new']);
    } elseif (isset($_POST['id'])) {
        $id = intval($_POST['id']);
    } else {
        die('ID not specified');
    }

        $querty = "SELECT * FROM pengguna WHERE id = $id";
        $result = mysqli_query($conn, $querty);

        if(!$result) {
            die("Query Error: " . mysqli_error($conn));
        }

        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
        } else {
            die('Record not found'); 
        }



                
?>
<?php
    if(isset($_POST['update'])) {
        $namaAnime = $_POST["namaAnime"];
        $genreAnime = $_POST["genreAnime"];
        $gambarAnime = $_FILES["gambarAnime"]["name"];
        $ratingAnime = $_POST["ratingAnime"];

        $query = "UPDATE pengguna SET 
                namaAnime = '$namaAnime',
                genreAnime = '$genreAnime',
                gambarAnime = '$gambarAnime',
                ratingAnime = '$ratingAnime'
                WHERE id = '$id'";

        $result = mysqli_query($conn, $query);

        if(!$result) {
            die("Query Error: " . mysqli_error($conn));
        }
        else{
            header("location: koneksi2.php?update_msg=Succesfully updated");
        }
    }

?>
    

    <form action="update.php?id_new=<?php echo $id; ?>" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        Nama    : <input type="text" name="namaAnime" value="<?php echo $row["namaAnime"] ?>" required><br><br>
        genreAnime : <input type="text" name="genreAnime" value="<?php echo $row["genreAnime"] ?>" required><br><br>    
        gambarAnime    : <input type="file" name="gambarAnime" value="<?php echo $row["gambarAnime"] ?>" ><br><br>
        ratingAnime : <input type="text" name="ratingAnime" value="<?php echo $row["ratingAnime"] ?>" required><br><br>
        <button type="submit" name="update" value="UPDATE">Simpan</button>
    </form>