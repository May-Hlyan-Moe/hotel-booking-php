<?php require "../layouts/header.php"; ?>
<?php require "../../config/config.php"; ?>

<?php

  if(!isset($_SESSION['adminname'])) {
    echo "<script> window.location.href='".ADMINURL."admins/login-admins.php' </script>";
  }


  if(isset($_GET['id'])) {

    $id = $_GET['id'];

    if(isset($_POST['submit'])) {

      $status = $_POST['status'];
      $update = $conn->prepare("UPDATE hotels SET status = :status WHERE id='$id'");
      $update->execute([
        ":status" => $status
      ]);

      echo "<script> window.location.href='".ADMINURL."hotels-admins/show-hotels.php' </script>";
    
    }

  }

?>

      <div class="row">
        <div class="col">
          <div class="card">
            <div class="card-body">
              <h4 class="card-title mb-5 d-inline" >Update Status</h4>
              <br />
              <h4 class="card-title mb-5 d-inline" >Choose Status (1 for active) or (0 for inactive)</h4>
              <form method="POST" action="status-hotels.php?id=<?php echo $id; ?>" enctype="multipart/form-data">

                <!-- Choose Status -->
                <select style="margin-top: 15px;" class="form-control" name="status">
                    <!-- <option>Choose Status</option> -->
                    <option value="1">1</option>
                    <option value="0">0</option>
                </select>

      
                <!-- Submit button -->
                <button style="margin-top: 10px;" type="submit" name="submit" class="btn btn-primary  mb-4 text-center">update</button>

          
              </form>

            </div>
          </div>
        </div>
      </div>
  

<?php require "../layouts/footer.php"; ?>