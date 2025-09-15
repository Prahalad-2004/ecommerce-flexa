<?php
session_start();
include('../middleware/adminMiddleware.php');
include('includes/header.php');
if (isset($_SESSION['message'])) {
    echo "<div class='alert alert-success'>" . $_SESSION['message'] . "</div>";
    unset($_SESSION['message']);
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin page</title>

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
                        <h4>Edit Category</h4>
                    </div>
                    <?php
                    if (isset($_GET['id'])) {
                        $id = $_GET['id'];
                        $category = getById("categories", $id);
                        if (mysqli_num_rows($category) > 0) {
                            $data = mysqli_fetch_array($category);
                    ?>
                            <div class="card-body">
                                <form action="code.php" method="POST" enctype="multipart/form-data">
                                    <div class="row">

                                        <div class="col-md-6">
                                            <input type="hidden" name="category_id" value="<?= $data['id'] ?>">
                                            <label for="">Name</label>
                                            <input type="text" name="name" value="<?= $data['name'] ?>" placeholder="Enter category name" class="form-control">
                                        </div>

                                        <div class="col-md-6">
                                            <label for="">Slug</label>
                                            <input type="text" name="slug" value="<?= $data['slug'] ?>" placeholder="Enter slug" class="form-control">
                                        </div>

                                        <div class="col-md-12">
                                            <label for="">Description</label>
                                            <textarea rows="3" name="description" placeholder="Enter description" class="form-control"><?= $data['description'] ?></textarea>
                                        </div>
                                        <div class="col-md-12">
                                            <label for="">Upload Image</label>
                                            <input type="file" name="image" class="form-control">
                                            <label for="">Current Image</label>
                                            <input type="hidden" name="old_image" value="<?= $data['image'] ?>">
                                            <img src="../uploads/<?= $data['image'] ?>" width="50px" height="50px" alt="image">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="">Meta Title</label>
                                            <input type="text" name="meta_title" value="<?= $data['meta_title'] ?>" placeholder="Enter meta title" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="">Meta Description</label>
                                            <textarea rows="3" name="meta_description" placeholder="Enter meta description" class="form-control"><?= $data['meta_description'] ?></textarea>
                                        </div>
                                        <div class="col-md-12">
                                            <label for="">Meta Keyword</label>
                                            <textarea rows="3" name="meta_keyword" placeholder="Enter meta keyword" class="form-control"><?= $data['meta_keyword'] ?></textarea>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="">Status</label>
                                            <input type="checkbox" <?= $data['status'] ? "checked" : "" ?> name="status">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="">Popular</label>
                                            <input type="checkbox" <?= $data['popular'] ? "checked" : "" ?> name="popular">
                                        </div>
                                        <div class="col-md-12">
                                            <button type="submit" class="btn btn-primary" name="update_category_btn">Update</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                    <?php
                        } else {
                            echo "Category not found";
                        }
                    } else {
                        echo "Id missing from url";
                    }
                    ?>

                </div>
            </div>


        </div>
    </div>
</body>

</html>
<?php include('includes/footer.php'); ?>