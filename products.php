<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
include("includes/header.php");
include("functions/userFunction.php");
if (isset($_GET['category'])) {

    $category_slug = $_GET['category'];

    $category_data = getSlugActive("categories", $category_slug);
    $category = mysqli_fetch_array($category_data);

    if ($category) {
        $cid = $category['id'];
        ?>

            <div class="py-3 bg-primary">
            <div class="container">
                <h6 class="text-white">
                    <a href="categories.php" class="text-white text-decoration-none">Home /</a>
                    <a href="categories.php" class="text-white text-decoration-none">Colections /</a>
                    <?= $category['name']; ?>
                </h6>
            </div>
            </div>
            <div class="py-3">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-10">

                        <h1 class=""><?= $category['name']; ?></h1>
                        <hr>
                        <div class="row">
                            <?php

                            $products = getProductsByCategory($cid);

                            if (mysqli_num_rows($products) > 0) {
                                foreach ($products as $item) {
                            ?>
                                    <div class="col-md-4 mb-2 ml-1 row">
                                        <div class="card shadow">
                                            <a href="product-view.php?product=<?= $item['slug'] ?>" class="text-decoration-none">
                                            
                                                <div class="card-body">
                                                    <img src="uploads/<?= $item['image'] ?>" alt="Product name" class="w-100 ">
                                                    <h4 class="text-center"><?= $item['name'] ?></h4>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                            <?php
                                }
                            } else {
                                echo 'No data available';
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
            </div>


        <?php
    } else {
        echo 'Something went wrong';
    }
} else {
    echo 'Something went wrong';
}
include("includes/footer.php"); ?>