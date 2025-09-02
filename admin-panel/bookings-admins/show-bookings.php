<?php 

  require "../layouts/header.php";
  require "../../config/config.php";

  if(!isset($_SESSION['adminname'])) {
    echo "<script> window.location.href = '".ADMINURL."admins/login-admins.php' </script>";
  }

  $bookings = $conn->query("SELECT * FROM bookings");
  $bookings->execute();

  $allBookings = $bookings->fetchAll(PDO::FETCH_OBJ);


?>

      <div class="row">
        <div class="col">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title mb-4 d-inline">Bookings</h5>
            
              <table class="table" style="font-size: 12px;">
                <thead>
                  <tr>
                    <th scope="col">#</th>
                    <th scope="col">check in</th>
                    <th scope="col">check out</th>
                    <th scope="col">email</th>
                    <th scope="col">phone number</th>
                    <th scope="col">full name</th>
                    <th scope="col">hotel name</th>
                    <th scope="col">room name</th>
                    <th scope="col">status</th>
                    <th scope="col">price per night</th>
                    <th scope="col">total payment</th>
                    <th scope="col">created at</th>
                    <th scope="col">delete</th>
                  </tr>
                </thead>
                <tbody>

                  <?php foreach ($allBookings as $booking) : ?>

                  <tr>
                    <th scope="row"> <?php echo $booking->id; ?> </th>
                    <td> <?php echo $booking->check_in; ?> </td>
                    <td> <?php echo $booking->check_out; ?> </td>
                    <td> <?php echo $booking->email; ?> </td>
                    <td> <?php echo $booking->phone_number; ?> </td>
                    <td> <?php echo $booking->full_name; ?> </td>
                    <td> <?php echo $booking->hotel_name; ?> </td>
                    <td> <?php echo $booking->room_name; ?> </td>
                    <td>  
                      <a href="<?php echo ADMINURL; ?>bookings-admins/status-bookings.php?id=<?php echo $booking->id; ?>" class="btn btn-warning  text-center " id="booking-status">
                        <?php echo $booking->status; ?>
                      </a>
                    </td>
                    <td> $<?php echo $booking->price_per_night; ?> </td>
                    <td> $<?php echo $booking->total_price; ?> </td>
                    <td> <?php echo $booking->created_at; ?> </td>
                    
                    <td>
                      <!-- <a href="<?php echo ADMINURL; ?>bookings-admins/delete-bookings.php?id=<?php echo $booking->id; ?>" class="btn btn-danger  text-center " onclick="return confirm('Are you committed to deleting the booking of ?')">
                        Delete 
                      </a> -->
                      <a href="<?php echo ADMINURL; ?>bookings-admins/delete-bookings.php?id=<?php echo $booking->id; ?>" class="btn btn-danger  text-center " 
                      onclick="return confirm('Are you committed to deleting the booking of <?php echo $booking->full_name; ?> ?')">
                        delete
                      </a>
                    </td>
                  </tr>

                  <?php endforeach; ?>
                  
                </tbody>
              </table> 
            </div>
          </div>
        </div>
      </div>


      <!-- <script>
        const status = document.getElementById("booking-status");

        if (status.innerText == "CONFIRMED") {
            status.className.remove("btn-warning");
            status.className.add("btn-primary");
        }
      </script> -->



<?php require "../layouts/footer.php"; ?>