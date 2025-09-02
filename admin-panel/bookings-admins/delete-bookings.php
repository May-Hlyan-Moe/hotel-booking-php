<?php 

    require "../layouts/header.php";
    require "../../config/config.php";

    if(!isset($_SESSION['adminname'])) {
        echo "<script> window.location.href = '".ADMINURL."admins/login-admins.php' </script>";
    }

    if(isset($_GET['id'])) {

        $id = $_GET['id'];

        $deleteBooking = $conn->query("DELETE FROM bookings WHERE id = '$id' ");
        $deleteBooking->execute();

        echo "<script> window.location.href = '".ADMINURL."bookings-admins/show-bookings.php' </script>";
    }

?>
