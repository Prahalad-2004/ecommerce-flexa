<script>
    paypal.Buttons({
       onclick(){
            var name = $('#name').val();
            var email = $('#email').val();
            var phone = $('#phone').val();
            var pincode = $('#pincode').val();
            var address = $('#address').val();

            if(name.length == 0){
                $('.name').text("*This field is required");
                return false;
            }else{
                $('.name').text("");
            }
            if(email.length == 0){
                $('.email').text("*This field is required");
            }else{
                $('.email').text("");
            }

            if(phone.length == 0){
                $('.phone').text("*This field is required");
            }else{
                $('.phone').text("");
            }

            if(pincode.length == 0){
                $('.pincode').text("*This field is required");
            }else{
                $('.pincode').text("");
            }

            if(address.length == 0){
                $('.address').text("*This field is required");                
            }else{
                $('.address').text("");
            }

            if(name.length == 0 || email.length == 0 || phone.length == 0 || pincode.length == 0 || address.length == 0){
                return false;
            }
        },
        createOrder: (data,actions) => {
            return actions.order.create({
                purchase_units: [{
                    amount: {
                        value: '<?= $totalPrice ?>'
                    }
                }]
            })
        },
        onApprove: (data,actions) => {
            return actions.order.capture().then(function(orderData) {
                console.log('Capture result',orderData,JSON.stringify(orderData,null,2));
                const transaction = orderData.purchase_units[0].payments.captures[0];
                alert(`Transaction ${transaction.status}: ${transaction.id}\n\nSee console for available details`);

            });
        }
    }).render('#paypal-button-container');
</script>