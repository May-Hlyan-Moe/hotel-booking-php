<?php require "layouts/header.php"; ?>
<?php require "../config/config.php"; ?>

<?php

  if(!isset($_SESSION['adminname'])) {
    echo "<script> window.location.href='".ADMINURL."admins/login-admins.php' </script>";
  }


  // count hotels

  $count_hotels = $conn->query("SELECT COUNT(*) AS count_hotels FROM hotels");
  $count_hotels->execute();

  $allHotel = $count_hotels->fetch(PDO::FETCH_OBJ);


  // count rooms

  $count_rooms = $conn->query("SELECT COUNT(*) AS count_rooms FROM rooms");
  $count_rooms->execute();

  $allRooms = $count_rooms->fetch(PDO::FETCH_OBJ);


  // count admins

  $count_admins = $conn->query("SELECT COUNT(*) AS count_admins FROM admins");
  $count_admins->execute();

  $allAdmins = $count_admins->fetch(PDO::FETCH_OBJ);


  // count bookings

  $count_bookings = $conn->query("SELECT COUNT(*) AS count_bookings FROM bookings");
  $count_bookings->execute();

  $allBookings = $count_bookings->fetch(PDO::FETCH_OBJ);

?>
            
      <div class="row">

        <!-- HOTELS -->
        <div class="col-md-3">
          <div class="card">
            <div class="card-body">
              <h2 class="card-title fw-bold">Hotels</h2>
              <!-- <h6 class="card-subtitle mb-2 text-muted">Bootstrap 4.0.0 Snippet by pradeep330</h6> -->
              <p class="card-text">number of hotels: <?php echo $allHotel->count_hotels; ?></p>
             
            </div>
          </div>
        </div>

        <!-- ROOMS -->
        <div class="col-md-3">
          <div class="card">
            <div class="card-body">
              <h2 class="card-title fw-bold">Rooms</h2>
              
              <p class="card-text">number of rooms: <?php echo $allRooms->count_rooms; ?></p>
              
            </div>
          </div>
        </div>

        <!-- ADMINS -->
        <div class="col-md-3">
          <div class="card">
            <div class="card-body">
              <h2 class="card-title fw-bold">Admins</h2>
              
              <p class="card-text">number of admins: <?php echo $allAdmins->count_admins; ?></p>
              
            </div>
          </div>
        </div>

        <!-- BOOKINGS -->
        <div class="col-md-3">
          <div class="card">
            <div class="card-body">
              <h2 class="card-title fw-bold">Bookings</h2>
              
              <p class="card-text">number of bookings: <?php echo $allBookings->count_bookings; ?></p>
              
            </div>
          </div>
        </div>

      </div>
   

<?php require "layouts/footer.php"; ?>