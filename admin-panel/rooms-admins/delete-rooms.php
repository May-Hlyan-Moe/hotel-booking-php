<?php require "../layouts/header.php"; ?>
<?php require "../../config/config.php"; ?>

<?php 

    if(!isset($_SESSION['adminname'])) {
        echo "<script> window.location.href='".ADMINURL."admins/login-admins.php' </script>";
    }

    if(isset($_GET['id'])) {

        $id = $_GET['id'];

        // delete image

        $getImage = $conn->query("SELECT * FROM rooms WHERE id = '$id'");
        $getImage->execute();

        $fetchImage = $getImage->fetch(PDO::FETCH_OBJ);

        unlink("../../images/" . $fetchImage->image);
        
        // delete room

        $deleteRoom = $conn->query("DELETE FROM rooms WHERE id = '$id' ");
        $deleteRoom->execute();

        echo "<script> window.location.href = '".ADMINURL."rooms-admins/show-rooms.php' <script>";
        
    }


?>

<?php require "../layouts/footer.php"; ?>