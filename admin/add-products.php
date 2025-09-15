<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('../middleware/adminMiddleware.php');
include('includes/header.php');

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add product page</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css">
    <!-- Font Awesome cdn -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- cdn for material panel -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded" rel="stylesheet" />


</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Add Product</h4>
                    </div>

                    <div class="card-body">
                        <form action="code.php" method="POST" enctype="multipart/form-data">
                            <div class="row">

                                <div class="col-md-12">
                                    <label class=" mb-0">Select Category</label>
                                    <select name="category_id" class="form-select mb-2">
                                        <option selected>Select Category</option>
                                        <?php
                                        $categories = getAll("categories");
                                        if (mysqli_num_rows($categories) > 0) {
                                            foreach ($categories as $item) {
                                        ?>
                                                <option value="<?= $item['id'] ?>"><?= $item['name'] ?></option>
                                            <?php
                                            }
                                        } else {
                                            ?>
                                            <option disabled>No category available</option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class=" mb-0">Name</label>
                                    <input type="text" required name="name" placeholder="Enter product name" class="form-control mb-2">
                                </div>

                                <div class="col-md-6">
                                    <label class=" mb-0">Slug</label>
                                    <input type="text" required name="slug" placeholder="Enter slug" class="form-control mb-2">
                                </div>


                                <div class="col-md-12">
                                    <label class=" mb-0">Small Description</label>
                                    <textarea rows="3" required name="small_description" placeholder="Enter small description" class="form-control mb-2"></textarea>
                                </div>

                                <div class="col-md-12">
                                    <label class=" mb-0">Description</label>
                                    <textarea rows="3" required name="description" placeholder="Enter description" class="form-control mb-2"></textarea>
                                </div>

                                <div class="col-md-6">
                                    <label class=" mb-0">Original Price</label>
                                    <input type="text" required name="original_price" placeholder="Enter original price" class="form-control mb-2">
                                </div>

                                <div class="col-md-6">
                                    <label class=" mb-0">Selling Price</label>
                                    <input type="text" required name="selling_price" placeholder="Enter selling price" class="form-control mb-2">
                                </div>

                                <div class="col-md-12">
                                    <label class=" mb-0">Upload Image</label>
                                    <input type="file" required name="image" class="form-control mb-2">
                                </div>

                                <div class="row">
                                    <div class="col-md-3">
                                        <label class=" mb-0">Quantity</label>
                                        <input type="number" required name="qty" placeholder="Enter quantity" class="form-control mb-2">
                                    </div>
                                    <div class="col-md-3">
                                        <label class=" mb-0">Status</label><br>
                                        <input type="checkbox" name="status">
                                    </div>
                                    <div class="col-md-3">
                                        <label class=" mb-0">Trending</label><br>
                                        <input type="checkbox" name="trending">
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <label class=" mb-0">Meta Title</label>
                                    <input type="text" required name="meta_title" placeholder="Enter meta title" class="form-control mb-2">
                                </div>
                                <div class="col-md-12">
                                    <label class=" mb-0">Meta Description</label>
                                    <textarea rows="3" required name="meta_description" placeholder="Enter meta description" class="form-control mb-2"></textarea>
                                </div>
                                <div class="col-md-12">
                                    <label class=" mb-0">Meta Keyword</label>
                                    <textarea rows="3" required name="meta_keyword" placeholder="Enter meta keyword" class="form-control mb-2"></textarea>
                                </div>

                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-primary" name="add_product_btn">Add Product</button>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>
            </div>


        </div>
    </div>
</body>

</html>
<?php include('includes/footer.php'); ?>