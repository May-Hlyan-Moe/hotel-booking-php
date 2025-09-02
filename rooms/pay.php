<?php require "../includes/header.php"; ?>
<?php require "../config/config.php"; ?>

<?php

    if(!isset($_SERVER['HTTP_REFERER'])) {
        // redirect them to your desired location
        echo "<script>window.location.href='".APPURL."'</script>";
        exit;
    }

?>

    <div class="hero-wrap js-fullheight" style="background-image: url('<?php echo APPURL; ?>images/image_2.jpg');" data-stellar-background-ratio="0.5">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text js-fullheight align-items-center justify-content-start" data-scrollax-parent="true">
          <div class="col-md-7 ftco-animate">
          	<h1>Pay Page for your Room</h1>
          	
            <div class="container">
                <div class="container">
                    PayPal Here
                    <br>
                    I don't think it would work because I don't have PayPal account!!!
                    <br>
                    <a href="<?php echo APPURL; ?>">Back to Home</a>
                </div>
    
            <!-- I don't think it would work because I don't have PayPal account!!! -->
            <!-- need proper link below  -->
                    <script src="https://www.paypal.com/sdk/..."></script>

                    <!-- Set up a container element for the button  -->
                    <div id="paypal-button-container"></div>
                    <script>
                        paypal.Buttons({
                        // Set up the transcationwhen a payment button is clicked
                        createOrderL (data, actions) => {
                            return actions.order.create({
                                purchase_units: [{
                                    amount: {
                                        value: '100'
                                    }
                                }]
                            });
                        },
                        // Finalize the transcation after payer approval
                        onApprove: (data, actions) => {
                            return actions.order.capture().then(function(orderData) {
                                window.location.href='http://localhost/hotel-booking';
                            });
                        }
                        }).render(#paypal-button-container);
                    </script>
                </div>
          </div>
        </div>
      </div>
    </div>

<?php require "../includes/footer.php"; ?>