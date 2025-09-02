<?php require "../layouts/header.php"; ?>
<?php require "../../config/config.php"; ?>

<?php

    if(!isset($_SESSION['adminname'])) {
        echo "<script> window.location.href='".ADMINURL."admins/login-admins.php' </script>";
    }

    if(isset($_GET['id'])) {

        $id = $_GET['id'];


        // delete image

        $getImage = $conn->query("SELECT * FROM hotels WHERE id = '$id'");
        $getImage->execute();

        $fetchImage = $getImage->fetch(PDO::FETCH_OBJ);

        unlink("../../images/" . $fetchImage->image);


        // delete hotel

        $delete = $conn->query("DELETE FROM hotels WHERE id='$id' ");
        $delete->execute();

        echo "<script> window.location.href='".ADMINURL."hotels-admins/show-hotels.php' </script>";
    }


?>