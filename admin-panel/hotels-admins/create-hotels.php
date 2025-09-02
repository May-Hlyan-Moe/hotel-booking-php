<?php require "../layouts/header.php"; ?>
<?php require "../../config/config.php"; ?>

<?php

  if(!isset($_SESSION['adminname'])) {
    echo "<script> window.location.href='".ADMINURL."/admins/login-admins.php'; </script>";
  }

  if(isset($_POST['submit'])) {

    if(empty($_POST['name']) OR empty($_FILES['image']) OR empty($_POST['description']) OR empty($_POST['location'])) {

      echo "<script> alert('one or more input are empty.'); </script>";

    } else {

      $name = $_POST['name'];
      $description = $_POST['description'];
      $location = $_POST['location'];

      $image = $_FILES['image']['name'];
      $dir = "../../images/" . basename($image);

      $create_hotel = $conn->prepare("INSERT INTO hotels (name, image, description, location) VALUES (:name, :image, :description, :location)");

      $create_hotel->execute([
        ":name" => $name,
        ":image" => $image,
        ":description" => $description,
        ":location" => $location,
      ]);

      if(move_uploaded_file($_FILES['image']['tmp_name'], $dir)) {
        echo "<script> window.location.href='".ADMINURL."hotels-admins/show-hotels.php' </script>";
      }

    }
  }



?>


      <div class="row">
        <div class="col">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title mb-5 d-inline">Create Hotels</h5>

              <form method="POST" action="<?php echo ADMINURL; ?>hotels-admins/create-hotels.php" enctype="multipart/form-data">

                <!-- Email input -->
                <div class="form-outline mb-4 mt-4">
                  <input type="text" name="name" id="form2Example1" class="form-control" placeholder="name" />
                </div>

                <!-- Image input -->
                <div class="form-outline mb-4 mt-4">
                  <input type="file" name="image" id="form2Example1" class="form-control"/>
                </div>

                <!-- Description input -->
                <div class="form-group">
                  <label for="exampleFormControlTextarea1">Description</label>
                  <textarea class="form-control" name="description" id="exampleFormControlTextarea1" rows="3"></textarea>
                </div>

                <!-- Location input -->
                <div class="form-outline mb-4 mt-4">
                  <label for="exampleFormControlTextarea1">Location</label>
                  <input type="text" name="location" id="form2Example1" class="form-control"/>          
                </div>

      
                <!-- Submit button -->
                <button type="submit" name="submit" class="btn btn-primary  mb-4 text-center">create</button>

          
              </form>

            </div>
          </div>
        </div>
      </div>


<?php echo require "../layouts/footer.php"; ?>