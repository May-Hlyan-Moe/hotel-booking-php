<?php require "../layouts/header.php"; ?>
<?php require "../../config/config.php"; ?>

<?php

    if(!isset($_SESSION['adminname'])) {
        echo "<script> window.location.href='".ADMINURL."admins/login-admins.php' </script>";
    }

    if(isset($_GET['id'])) {

        $id = $_GET['id'];

        $rooms = $conn->query("SELECT * FROM rooms WHERE id = '$id'");
        $rooms->execute();

        $roomsingle = $rooms->fetch(PDO::FETCH_OBJ);


        $hotels = $conn->query("SELECT * FROM hotels");
        $hotels->execute();

        $allHotels = $hotels->fetchAll(PDO::FETCH_OBJ);


        if(isset($_POST['submit'])) {

            $name = $_POST['name'];
            $price = $_POST['price'];
            $num_persons = $_POST['num_persons'];
            $size = $_POST['size'];
            $view = $_POST['view'];
            $num_beds = $_POST['num_beds'];
            $hotel_id = $_POST['hotel_id'];
            $hotel_name = $_POST['hotel_name'];

            $updateRoom = $conn->prepare("UPDATE rooms SET name = :name, price = :price, num_persons = :num_persons, size = :size, view = :view, num_beds = :num_beds, hotel_id = :hotel_id, hotel_name = :hotel_name WHERE id = '$id' ");

            $updateRoom->execute([
              ":name" => $name,
              ":price" => $price,
              ":num_persons" => $num_persons,
              ":size" => $size,
              ":view" => $view,
              ":num_beds" => $num_beds,
              ":hotel_id" => $hotel_id,
              ":hotel_name" => $hotel_name
            ]);

            echo "<script> window.location.href = '".ADMINURL."rooms-admins/show-rooms.php' </script>";
            
        }
    }


?>


    <div class="row">
        <div class="col">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title mb-5 d-inline">Update Room</h5>

              <form method="POST" action="update-rooms.php?id=<?php echo $id; ?>" enctype="multipart/form-data">

                <!-- Name update -->
                <div class="form-outline mb-4 mt-4">
                  <label for="exampleFormControlTextarea1">Name</label>
                  <input type="text" value="<?php echo $roomsingle->name; ?>" name="name" id="form2Example1" class="form-control"/>
                </div>

                <!-- Price update -->
                <div class="form-outline mb-4 mt-4">
                  <label for="exampleFormControlTextarea1">Price</label>
                  <input type="text" value="<?php echo $roomsingle->price; ?>" name="price" id="form2Example1" class="form-control"/>
                </div>

                <!-- num of persons update -->
                <div class="form-outline mb-4 mt-4">
                  <label for="exampleFormControlTextarea1">num of persons</label>
                  <input type="text" value="<?php echo $roomsingle->num_persons; ?>" name="num_persons" id="form2Example1" class="form-control"/>
                </div>

                <!-- size update -->
                <div class="form-outline mb-4 mt-4">
                  <label for="exampleFormControlTextarea1">size</label>
                  <input type="text" value="<?php echo $roomsingle->size; ?>" name="size" id="form2Example1" class="form-control"/>
                </div>

                <!-- view update -->
                <div class="form-outline mb-4 mt-4">
                  <label for="exampleFormControlTextarea1">view</label>
                  <input type="text" value="<?php echo $roomsingle->view; ?>" name="view" id="form2Example1" class="form-control"/>
                </div>

                <!-- num of beds update -->
                <div class="form-outline mb-4 mt-4">
                  <label for="exampleFormControlTextarea1">num of beds</label>
                  <input type="text" value="<?php echo $roomsingle->num_beds; ?>" name="num_beds" id="form2Example1" class="form-control"/>
                </div>

                <!-- hotel id update -->
                <h4 class="card-title mb-5 d-inline">Choose Hotel</h4>
                <select class="form-control" name="hotel_id">

                    <?php foreach($allHotels as $hotel) : ?>

                        <option value="<?php echo $hotel->id; ?>">
                            <?php echo $hotel->name; ?>
                        </option>

                    <?php endforeach ?>

                </select>

                <br />
                
                <!-- hotel name update -->
                <h4 class="card-title mb-5 d-inline">Choose Hotel Again</h4>
                <select class="form-control" name="hotel_name">

                    <?php foreach($allHotels as $hotel) : ?>

                        <option value="<?php echo $hotel->name; ?>">
                            <?php echo $hotel->name; ?>
                        </option>

                    <?php endforeach ?>

                </select>

                <br />


                <!-- Submit button -->
                <button type="submit" name="submit" class="btn btn-primary  mb-4 text-center">update</button>

              </form>

            </div>
          </div>
        </div>
    </div>



<?php require "../layouts/footer.php"; ?>