<?php 

  require "../layouts/header.php";
  require "../../config/config.php";

  if(!isset($_SESSION['adminname'])) {
    echo "<script> window.location.href = '".ADMINURL."admins/login-admins.php' </script>";
  }

  if(isset($_GET['id'])) {

    $id = $_GET['id'];

    if(isset($_POST['submit'])) {

        $status = $_POST['status'];

        $updateBooking = $conn->prepare("UPDATE bookings SET status = :status WHERE id='$id' ");
        $updateBooking->execute([
            ":status" => $status
        ]);

        echo "<script> window.location.href = '".ADMINURL."bookings-admins/show-bookings.php' </script>";
    }
  }


?>


    <div class="row">
        <div class="col">
          <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-5 d-inline" >Update Status</h4>
                <br />
                
                <form method="POST" action="status-bookings.php?id=<?php echo $id; ?>" enctype="multipart/form-data">

                    <!-- Choose Status -->
                    <select style="margin-top: 15px;" class="form-control" name="status">
                        <!-- <option>Choose Status</option> -->
                        <option value="Pending">Pending</option>
                        <option value="Confirmed">Confirmed</option>
                        <option value="Done">Done</option>
                    </select>

        
                    <!-- Submit button -->
                    <button style="margin-top: 10px;" type="submit" name="submit" class="btn btn-primary  mb-4 text-center">update</button>
            
                </form>

            </div>
          </div>
        </div>
    </div>


<?php require "../layouts/footer.php"; ?>