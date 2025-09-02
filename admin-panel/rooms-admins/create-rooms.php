<?php require "../layouts/header.php"; ?>
<?php require "../../config/config.php"; ?>

<?php

  if(!isset($_SESSION['adminname'])) {
    echo "<script> window.location.href='".ADMINURL."admins/login-admins.php' </script>";
  }

  $hotels = $conn->query("SELECT * FROM hotels");
  $hotels->execute();

  $allHotels = $hotels->fetchAll(PDO::FETCH_OBJ);


  if(isset($_POST['submit'])) {

    if(empty($_POST['name']) OR empty($_FILES['image']) OR empty($_POST['price']) OR empty($_POST['num_persons']) OR empty($_POST['num_beds']) OR empty($_POST['size']) OR empty($_POST['view'])) {

      echo "<script> alert('One or more input are empty.') </script>";

    } else {

      // if ($_POST['hotel_name'] != $_POST['hotel_name_check']) {

      //   echo "<script> alert('Please check the hotel name again.') </script>";

      // } else {


        $name = $_POST['name'];
        $price = $_POST['price'];
        $num_persons = $_POST['num_persons'];
        $num_beds = $_POST['num_beds'];
        $size = $_POST['size'];
        $view = $_POST['view'];
        $hotel_name = $_POST['hotel_name'];
        $hotel_id = $_POST['hotel_id'];

        $image = $_FILES['image']['name'];
        $dir = "../../images" .basename($image);

        $create_room = $conn->prepare("INSERT INTO rooms (name, image, price, num_persons, size, view, num_beds, hotel_id, hotel_name) VALUES (:name, :image, :price, :num_persons, :size, :view, :num_beds, :hotel_id, :hotel_name)");

        $create_room->execute([
          ":name" => $name,
          ":image" => $image,
          ":price" => $price,
          ":num_persons" => $num_persons,
          ":size" => $size,
          ":view" => $view,
          ":num_beds" => $num_beds,
          ":hotel_id" => $hotel_id,
          ":hotel_name" => $hotel_name,

        ]);


        if(move_uploaded_file($_FILES['image']['tmp_name'], $dir)) {

          echo "<script> window.location.href = '".ADMINURL."rooms-admins/show-rooms.php'; </script>";

        }

      // }
    }
  }


?>


      <div class="row">
        <div class="col">
          <div class="card">
            <div class="card-body">
              <h3 class="card-title mb-5 d-inline">Create Rooms</h3>
              
              <form method="POST" action="create-rooms.php" enctype="multipart/form-data">

                <!-- Name input -->
                <div class="form-outline mb-4 mt-4">
                  <input type="text" name="name" id="form2Example1" class="form-control" placeholder="name" />
                </div>

                <!-- Image input -->
                <div class="form-outline mb-4 mt-4">
                  <input type="file" name="image" id="form2Example1" class="form-control" />
                </div>  

                <!-- Price input -->
                <div class="form-outline mb-4 mt-4 d-inline">
                  $ <input type="text" name="price" id="form2Example1" class="form-control d-inline" placeholder="price" />
                </div>

                <!-- num_persons input -->
                <div class="form-outline mb-4 mt-4">
                  <input type="text" name="num_persons" id="form2Example1" class="form-control" placeholder="num_persons" />
                </div> 

                <!-- num_beds input -->
                <div class="form-outline mb-4 mt-4">
                  <input type="text" name="num_beds" id="form2Example1" class="form-control" placeholder="num_beds" />
                </div> 

                <!-- size input -->
                <div class="form-outline mb-4 mt-4">
                  m2 <input type="text" name="size" id="form2Example1" class="form-control" placeholder="size" />
                </div> 

                <!-- view input -->
                <div class="form-outline mb-4 mt-4">
                  <input type="text" name="view" id="form2Example1" class="form-control" placeholder="view" />
                </div> 

                <h4 class="card-title mb-5 d-inline">Choose Hotel Name</h4>
                <select class="form-control" name="hotel_name">

                  <?php foreach ($allHotels as $hotel) : ?>

                    <option value="<?php echo $hotel->name; ?>">
                      <?php echo $hotel->name; ?>
                    </option>

                  <?php endforeach; ?>
              
                </select>

                <br>

                <h4 class="card-title mb-5 d-inline">Choose Same Hotel Once Again</h4>
                <select class="form-control" name="hotel_id">

                  <?php foreach($allHotels as $hotel) : ?>
                  
                    <option value="<?php echo $hotel->id; ?>"><?php echo $hotel->name; ?></option>

                  <?php endforeach; ?>

                </select>

                <br>

                <!-- Submit button -->
                <button type="submit" name="submit" class="btn btn-primary  mb-4 text-center">create</button>

          
              </form>

            </div>
          </div>
        </div>
      </div>


<?php require "../layouts/footer.php"; ?>
