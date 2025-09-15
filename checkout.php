<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("functions/userFunction.php");
include("includes/header.php");
include("authenticate.php");
?>
<div class="py-3 bg-primary">
    <div class="container">
        <h6 class="text-white">
            <a href="index.php" class="text-white text-decoration-none">Home /</a>
            <a href="cart.php" class="text-white text-decoration-none">Checkout </a>
        </h6>
    </div>
</div>
<div class="py-5">

    <div class="container">
        <div class="card">
            <div class="card-body shadow">
                <form action="./functions/placeorder.php" method="POST">
                    <div class="row ">
                        <div class="col-md-7">
                            <h5>Basic Details</h5>
                            <hr>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold">Name</label>
                                    <input type="text" name="name" id="name" required placeholder="Enter your full name" class="form-control">
                                    <small class="text-danger name"></small>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold">E-mail</label>
                                    <input type="email" name="email" id="email" required placeholder="Enter your email" class="form-control">
                                    <small class="text-danger email"></small>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold">Phone</label>
                                    <input type="text" name="phone" id="phone" required placeholder="Enter your phone number" class="form-control">
                                    <small class="text-danger phone"></small>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold">Pin Code</label>
                                    <input type="text" name="pincode" id="pincode" required placeholder="Enter your pin code" class="form-control">
                                    <small class="text-danger pincode"></small>
                                </div>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="fw-bold">Address</label>
                                <textarea name="address" id="address" required class="form-control" rows="7"></textarea>
                                <small class="text-danger address"></small>
                            </div>
                        </div>


                        <div class="col-md-5">
                            <h5>Order Details</h5>
                            <hr>
                            <?php $items = getCartItems();
                            $totalPrice = 0;
                            foreach ($items as $citem) {
                            ?>
                                <div class="mb-1 border">
                                    <div class="row align-items-center">
                                        <div class="col-md-2">
                                            <img src="uploads/<?= $citem["image"]; ?>" alt="image" width="60px">
                                        </div>
                                        <div class="col-md-5">
                                            <label><?= $citem["name"]; ?></label>
                                        </div>
                                        <div class="col-md-3">
                                            <label><?= $citem["selling_price"]; ?></label>
                                        </div>
                                        <div class="col-md-2">
                                            <label>x <?= $citem["prod_qty"]; ?></label>
                                        </div>
                                    </div>
                                </div>

                            <?php
                                $totalPrice += $citem["selling_price"] * $citem["prod_qty"];
                            }
                            ?>
                            <hr>
                            <h5>Total Price : <span class="float-end fw-bold"><?= $totalPrice ?></span></h5>
                            <div class="">
                                <input type="hidden" name="payment_mode" value="COD">
                                <button type="submit" name="placeOrderBtn" class="btn btn-success w-100 mb-3">Confirm and place order</button>
                                <div id="paypal-button-container"></div>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

<?php include("includes/footer.php"); ?>

<script
    src="https://www.paypal.com/sdk/js?client-id=Ae16lGivka3nYy6z2Hn4dlO3hnjX23aWxthWkLYb_sj_f85-pKpgPc3Jazz7-z5GcH0uzf6MHzXPsP9a&buyer-country=US&currency=USD&components=buttons&enable-funding=venmo,paylater,card"
    data-sdk-integration-source="developer-studio"></script>



<script>
    paypal.Buttons({

        onClick: function(data, actions) {
            console.log("onclick");
            var name = $('#name').val().trim();
            var email = $('#email').val().trim();
            var phone = $('#phone').val().trim();
            var pincode = $('#pincode').val().trim();
            var address = $('#address').val().trim();

            let hasError = false;

            if (name === "") {
                $('.name').text("*This field is required");
                hasError = true;
            } else {
                $('.name').text("");
            }

            if (email === "") {
                $('.email').text("*This field is required");
                hasError = true;
            } else {
                $('.email').text("");
            }

            if (phone === "") {
                $('.phone').text("*This field is required");
                hasError = true;
            } else {
                $('.phone').text("");
            }

            if (pincode === "") {
                $('.pincode').text("*This field is required");
                hasError = true;
            } else {
                $('.pincode').text("");
            }

            if (address === "") {
                $('.address').text("*This field is required");
                hasError = true;
            } else {
                $('.address').text("");
            }


            if (hasError) {
                return actions.reject();
            }

            return actions.resolve();
        },

        createOrder: function(data, actions) {
            console.log("order");
            return actions.order.create({
                purchase_units: [{
                    amount: {
                        value: '0.1' //'<?= $totalPrice ?>'
                    }
                }]
            });
        },

        onApprove: function(data, actions) {
            return actions.order.capture().then(function(orderData) {
                // console.log('Capture result', orderData, JSON.stringify(orderData, null, 2));
                const transaction = orderData.purchase_units[0].payments.captures[0];

                var name = $('#name').val().trim();
                var email = $('#email').val().trim();
                var phone = $('#phone').val().trim();
                var pincode = $('#pincode').val().trim();
                var address = $('#address').val().trim();
                var data = {
                    'name': name,
                    'email': email,
                    'phone': phone,
                    'pincode': pincode,
                    'address': address,
                    'patment_mode': "Paied by paypal",
                    'payment_id': transaction.id,
                    'placeOrderBtn':true
                }
                $.ajax({
                    method: "POST",
                    url: "./functions/placeorder.php",
                    data: data,
                    success: function(response) {
                        if(response == 201){
                            alertify.success('Order placed successfully.');
                            actions.redirect('functions/my-orders.php')
                        }else{
                            console.log(response);
                        }
                    }
                });
                // alert(`Transaction ${transaction.status}: ${transaction.id}\n\nSee console for available details`);
            });
        }

    }).render('#paypal-button-container');
</script>