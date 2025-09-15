<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
include("functions/userFunction.php");
include("includes/header.php");
include("includes/slider.php");
?>

<div class="py-5">   
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h4>Trending Products</h4>
                
                <div class="underline mb-2"></div>                 
                <div class="owl-carousel">
                    <?php
                        $trendingProducts = getAllTrending('products');

                        if (mysqli_num_rows($trendingProducts) > 0) {
                            foreach ($trendingProducts as $item) {
                                ?>
                                    <div class="item">
                                        <div class="card shadow">
                                            <a href="product-view.php?product=<?= $item['slug'] ?>">
                                            
                                                <div class="card-body">
                                                    <img src="uploads/<?= $item['image'] ?>" alt="Product name" class="w-100 ">
                                                    <h6 class="text-center "><?= $item['name'] ?></h6>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                <?php
                            }
                        }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="py-5 bg-f2f2f2">   
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h4>About Us</h4>
                <div class="underline mb-2"></div>
                <p>
                    Welcome to Flexa, your trusted online destination for quality, value, and convenience. We are a passionate team of innovators and product curators dedicated to making your shopping experience seamless and enjoyable. At Flexa, we believe in offering more than just products — we provide solutions that enhance everyday life. 
                </p>
                <br>
                <P>
                    Whether you're browsing for the latest trends, essential items, or unique finds, our diverse collection is handpicked to meet your needs and exceed your expectations. With a strong commitment to customer satisfaction, secure transactions, and fast delivery, Flexa is more than just an eCommerce platform — it’s a community built on trust, innovation, and excellence. Join thousands of happy customers who shop smart, shop easy, and shop confidently with Flexa.
                </p>
            </div>
        </div>
    </div>
</div>

<div class="py-5 bg-dark">   
    <div class="container">
        <div class="row">
            <div class="col-md-3">
                <h4 class="text-white">E-shop</h4>
                <div class="underline mb-2"></div>
                <a href="index.php" class="text-white text-decoration-none"><i class="fa fa-angle-right"></i>Home</a><br>
                <a href="#" class="text-white text-decoration-none"><i class="fa fa-angle-right"></i>About us</a><br>
                <a href="cart.php" class="text-white text-decoration-none"><i class="fa fa-angle-right"></i>My Cart</a><br>
                <a href="categories.php" class="text-white text-decoration-none"><i class="fa fa-angle-right"></i>Our Collection</a>
            </div>
            <div class="col-md-3 text-white">
                <h4>Address</h4>
                <p>
                    #24,Ground floor,
                    4th street, xyz layout,
                    West Bengal, India.
                </p>
                <a href="tel:+919876543210" class="text-white text-decoration-none"><i class="fa fa-phone"></i> +91 9876543210</a><br>
                <a href="mailto:xyz@gmail.com" class="text-white text-decoration-none"><i class="fa fa-envelope"></i> xyz@gmail.com</a>
            </div>
            <div class="col-md-6">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d117925.21689713071!2d88.26495072304368!3d22.535564936772765!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39f882db4908f667%3A0x43e330e68f6c2cbc!2sKolkata%2C%20West%20Bengal!5e0!3m2!1sen!2sin!4v1750743816130!5m2!1sen!2sin" width="600" height="200" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </div>
</div>
<div class="py-2 bg-danger">
    <div class="text-center">
        <p class="mb-0 text-white">
            All rights reserved. Copyright @ <a href="https://github.com/Arunmaity2003" target="_blank" class="text-white text-decoration-none">devCoder</a> - <?= date('Y') ?>
        </p>
    </div>
</div>

<?php include("includes/footer.php"); ?>
<script>
    $(document).ready(function () {
        $('.owl-carousel').owlCarousel({
            loop:true,
            margin:10,
            
            responsive:{
                0:{
                    items:1
                },
                600:{
                    items:3
                },
                1000:{
                    items:4
                }
            }
        })
    });
</script>