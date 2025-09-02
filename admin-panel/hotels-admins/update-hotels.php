<?php require "../layouts/header.php"; ?>
<?php require "../../config/config.php"; ?>

<?php

  if(!isset($_SESSION['adminname'])) {
    echo "<script> window.location.href='".ADMINURL."admins/login-admins.php' </script>";
  }


  if(isset($_GET['id'])) {

    $id = $_GET['id'];

    $hotels = $conn->query("SELECT * FROM hotels WHERE id='$id'");
    $hotels->execute();

    $hotelSingle = $hotels->fetch(PDO::FETCH_OBJ);

    // image
    $images = $conn->query("SELECT image FROM hotels WHERE id='$id'");
    $images->execute();

    $image = $images->fetch(PDO::FETCH_OBJ);


    if(isset($_POST['submit'])) {

      if(empty($_POST['name']) OR empty($_POST['description']) OR empty($_POST['location'])) {

        echo "<script> alert('one or more inputs are empty.') </script>";

      } else {

            $name = $_POST['name'];
            $description = $_POST['description'];
            $location = $_POST['location'];

            $update = $conn->prepare("UPDATE hotels SET name = :name, description = :description, location = :location WHERE id = '$id'");
            $update->execute([
              ":name" => $name,
              ":description" => $description,
              ":location" => $location
            ]);

            echo "<script> window.location.href='".ADMINURL."hotels-admins/show-hotels.php' </script>";

      }
      
    }

  }


?>

      <div class="row">
        <div class="col">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title mb-5 d-inline">Update Hotel</h5>

              <form method="POST" action="update-hotels.php?id=<?php echo $id; ?>" enctype="multipart/form-data">

                <!-- Name update -->
                <div class="form-outline mb-4 mt-4">
                  <label for="exampleFormControlTextarea1">Name</label>
                  <input type="text" value="<?php echo $hotelSingle->name; ?>" name="name" id="form2Example1" class="form-control"/>
                </div>

                <!-- Description update -->
                <div class="form-group">
                  <label for="exampleFormControlTextarea1">Description</label>
                  <textarea class="form-control" name="description" id="exampleFormControlTextarea1" rows="3">
                    <?php echo $hotelSingle->description; ?>
                  </textarea>
                </div>

                <!-- Location update -->
                <div class="form-outline mb-4 mt-4">
                  <label for="exampleFormControlTextarea1">Location</label>
                  <input type="text" value="<?php echo $hotelSingle->location; ?>" name="location" id="form2Example1" class="form-control"/>             
                </div>

                <!-- Submit button -->
                <button type="submit" name="submit" class="btn btn-primary  mb-4 text-center">update</button>

              </form>

            </div>
          </div>
        </div>
      </div>
  

<?php require "../layouts/footer.php"; ?>
