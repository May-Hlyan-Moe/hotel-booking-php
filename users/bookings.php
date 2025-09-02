<?php include "../includes/header.php"; ?>
<?php include "../config/config.php"; ?>

<?php

    if (isset($_GET['id'])) {
        $id = $_GET['id'];

        if($_SESSION['id'] != $id) {
            echo "<script> window.location.href='".APPURL."' </script>";
        }

        $bookings = $conn->query("SELECT * FROM bookings WHERE user_id='$id'");
        $bookings->execute();

        $allBookings = $bookings->fetchAll(PDO::FETCH_OBJ);

    } else {
        echo "<script> window.location.href='".APPURL."404.php' </script>";
    }



?>

<div class="container">

    <?php if(count($allBookings) > 0) : ?>

        <table class="table mt-4">
            <thead>
                <tr>
                    <th scope="col">full name</th>
                    <th scope="col">email</th>
                    <th scope="col">phone number</th>
                    <th scope="col">room name</th>
                    <th scope="col">hotel name</th>
                    <th scope="col">check in</th>
                    <th scope="col">check out</th>
                    <th scope="col">status</th>
                    <th scope="col">total price</th>
                    <th scope="col">booked at</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($allBookings as $booking) : ?>
                    <tr>
                        <th><?php echo $booking->full_name; ?></th>
                        <th><?php echo $booking->email; ?></th>
                        <th><?php echo $booking->phone_number; ?></th>
                        <th><?php echo $booking->room_name; ?></th>
                        <th><?php echo $booking->hotel_name; ?></th>
                        <th><?php echo $booking->check_in; ?></th>
                        <th><?php echo $booking->check_out; ?></th>
                        <th><?php echo $booking->status; ?></th>
                        <th>$<?php echo $booking->total_price; ?></th>
                        <th><?php echo $booking->created_at ?></th>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>

    <?php else : ?>

        <div class="alert alert-primary" role="alert">
            You have not made any bookings just yet.
        </div>
    
    <?php endif ?>

</div>

<?php include "../includes/footer.php"; ?>