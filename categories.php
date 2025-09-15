<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("includes/header.php");
include("functions/userFunction.php");
?>

<div class="py-3 bg-primary">
    <div class="container">
        <h6 class="text-white">
            <a href="index.php" class="text-white text-decoration-none">Home /</a>
            <a href="categories.php" class="text-white text-decoration-none">Collections </a>
        </h6>
    </div>
</div>
<div class="py-3">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">

                <h2 class="">Our Categories</h2>
                <hr>
                <div class="row">
                    <?php

                    $categories = getAllActive("categories");

                    if (mysqli_num_rows($categories) > 0) {
                        foreach ($categories as $item) {
                    ?>
                            <div class="col-md-3 mb-2">
                               <a href="products.php?category=<?= htmlspecialchars($item['slug'], ENT_QUOTES) ?>" class="text-decoration-none">

                                <div class="card shadow">
                                    <div class="card-body">
                                        <img src="uploads/<?= htmlspecialchars($item['image'], ENT_QUOTES) ?>" alt="category image">
                                        <h4 class="text-center"><?= htmlspecialchars($item['name'], ENT_QUOTES) ?></h4>

                                    </div>
                                </div>
                                </a>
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


<?php include("includes/footer.php"); ?>