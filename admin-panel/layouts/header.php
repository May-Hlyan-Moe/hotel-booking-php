<?php 

  session_start();
  define("ADMINURL", "http://localhost/hotel-booking/admin-panel/");
  define('APPURL', 'http://localhost/hotel-booking/');
  

  if(!isset($_SESSION['adminname'])) {
    echo "<script> window.location.href='".ADMINURL."admins/login-admins.php' </script>";
  }


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <!-- This file has been downloaded from Bootsnipp.com. Enjoy! -->
    <title>Admin Panel</title>
        <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="http://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" rel="stylesheet">
     <link href="<?php echo ADMINURL; ?>/styles/style.css" rel="stylesheet">
    <script src="http://code.jquery.com/jquery-1.11.1.min.js"></script>
    <script src="http://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>

    <link rel="stylesheet" href="<?php echo APPURL; ?>css/animate.css">
    <link rel="stylesheet" href="<?php echo APPURL; ?>css/owl.carousel.min.css">
    <link rel="stylesheet" href="<?php echo APPURL; ?>css/owl.theme.default.min.css">
    <link rel="stylesheet" href="<?php echo APPURL; ?>css/magnific-popup.css">

    <link rel="stylesheet" href="<?php echo APPURL; ?>css/bootstrap-datepicker.css">
    <link rel="stylesheet" href="<?php echo APPURL; ?>css/jquery.timepicker.css">

    <link rel="stylesheet" href="<?php echo APPURL; ?>css/flaticon.css">
    <link rel="stylesheet" href="<?php echo APPURL; ?>css/style.css">

    <link rel="stylesheet" href="<?php echo APPURL; ?>css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo ADMINURL; ?>bootstrap/bootstrap-grid.css">
    <link rel="stylesheet" href="<?php echo ADMINURL; ?>bootstrap/bootstrap-reboot.css">

    <script src="<?php echo ADMINURL; ?>bootstrap/bootstrap.bundle.min.js" ></script>

    <style>
      nav {
        font-size: 16px;
      }

      .card {
        padding: 20px;
      }
    </style>
</head>
<body>
<div id="wrapper">
    <nav class="navbar header-top fixed-top navbar-expand-lg  navbar-dark bg-dark">
      <div class="container">
          <a class="navbar-brand fw-bold" href="#">LOGO</a>
          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarText" aria-controls="navbarText"
          aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>

        <div class="collapse navbar-collapse" id="navbarText">


          <?php if(isset($_SESSION['adminname'])) : ?>

            <ul class="navbar-nav side-nav ml-auto" >
              <li class="nav-item active">
                <a class="nav-link" style="margin-left: 20px;" href="<?php echo ADMINURL; ?>index.php">Home
                  <span class="sr-only">(current)</span>
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="<?php echo ADMINURL; ?>admins/admins.php" style="margin-left: 20px;">Admins</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="<?php echo ADMINURL; ?>hotels-admins/show-hotels.php" style="margin-left: 20px;">Hotels</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="<?php echo ADMINURL; ?>rooms-admins/show-rooms.php" style="margin-left: 20px;">Rooms</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="<?php echo ADMINURL; ?>bookings-admins/show-bookings.php" style="margin-left: 20px;">Bookings</a>
              </li>
            </ul>

          <?php endif; ?>

          <ul class="navbar-nav ml-md-auto d-md-flex">
          
          <?php if(!isset($_SESSION['adminname'])) : ?>

              <li class="nav-item">
                <a class="nav-link" href="<?php echo ADMINURL; ?>login-admins.php">login
                </a>
              </li>

            <?php else: ?>

              <li class="nav-item">
                <a class="nav-link" href="<?php echo ADMINURL; ?>index.php">Home
                  <span class="sr-only">(current)</span>
                </a>
              </li>

              <li class="nav-item">
                <a class="nav-link">
                  <?php echo $_SESSION['adminname']; ?>
                </a>
              </li>

              <li>
                <a class="nav-link" href="<?php echo ADMINURL; ?>logout.php" onclick="return confirm('Are you sure to logout?')">
                  Logout
                </a> 
              </li>    
          
            <?php endif; ?>

          </ul>

          
        </div>
      </div>
    </nav>
    <div class="container-fluid">