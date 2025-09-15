<?php
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    include("includes/header.php");
    include("functions/userFunction.php");
    if (isset($_GET['product'])) {
        $product_slug = $_GET['product'];

        // $product_data = getSlugActive("products", $product_slug);
        // $product = mysqli_fetch_array($product_data);
        $product_data = getSlugActive("products", $product_slug);
        $product = mysqli_fetch_array($product_data);

        $category_id = $product['category_id'];
        $category_data = getIdActive("categories", $category_id);
        $category = mysqli_fetch_array($category_data);


        

        if($product){
            ?>
            <div class="py-3 bg-primary">
            <div class="container">
                <h6 class="text-white">
                    <a href="categories.php" class="text-white text-decoration-none">Home /</a>
                    <a href="categories.php" class="text-white text-decoration-none">Collections /</a>
                    <?= $category['name']; ?>
                </h6>
            </div>
            </div>
            <div class="bg-light py-4">
                <div class="container product_data mt-3">
                <div class="row">
                    <div class="col-md-4">
                        <div class="shadow">
                            <img src="uploads/<?= $product['image']; ?>" alt="Product image" class="w-100">
                        </div>
                    </div>
                    <div class="col-md-8">
                        <h4 class="fw-bold"><?=$product['name']; ?>
                        <span class="float-end text-danger"><?php if($product['trending']){ echo 'Trending';} ?></span></h4>
                        <hr>
                        <p><?=$product['small_description']; ?></p>
                        <div class="row">
                            <div class="col-md-6">
                                <h5> Rs <span class="text-success fw-bold"><?=$product['selling_price']; ?></span></h5>
                            </div>
                            <div class="col-md-6">
                                <h5> Rs <s class="text-danger"><?=$product['original_price']; ?></s></h5>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                
                                <div class="input-group mb-3" style="width:130px">
                                    <button class="input-group-text decrement-btn">-</button>
                                    <input type="text" class="form-control bg-white input-qty text-center" value="1" readonly>
                                    <button class="input-group-text increment-btn">+</button>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <button class="btn btn-primary px-4 addToCartBtn" value="<?=$product['id']; ?>"><i class="fa fa-shopping-cart me-2"></i>Add to Cart</button>
                            </div>
                            <div class="col-md-6">
                                <button class="btn btn-danger px-4"><i class="fa fa-heart me-2"></i> Add to Whislist</button>
                            </div>
                        </div>

                        <hr>
                        <h6>Product description:</h6>
                        <p><?=$product['description']; ?></p>
                    </div>
                </div>
            </div>
            </div>
            <?php
        }else {
            echo 'Product not found';
    }
} else {
    echo 'Something went wrong';
}
include("includes/footer.php"); ?>