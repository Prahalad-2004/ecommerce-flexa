<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../config/dbcon.php");
include("../functions/myFunction.php");

if (isset($_POST["add_category_btn"])) {

    $name = mysqli_real_escape_string($con, $_POST['name']);
    $slug = mysqli_real_escape_string($con, $_POST['slug']);
    $description = mysqli_real_escape_string($con, $_POST['description']);
    $meta_title = mysqli_real_escape_string($con, $_POST['meta_title']);
    $meta_description = mysqli_real_escape_string($con, $_POST['meta_description']);
    $meta_keyword = mysqli_real_escape_string($con, $_POST['meta_keyword']);
    $status = isset($_POST['status']) ? '1' : '0';
    $popular = isset($_POST['popular']) ? '1' : '0';

    $image = $_FILES['image']['name'];
    $path = "../uploads";

    $image_ext = pathinfo($image, PATHINFO_EXTENSION);
    $filename = time() . "." . $image_ext;

    $cate_query = "INSERT INTO categories 
    (name,slug,description,meta_title,meta_description,meta_keyword,status,popular,image) 
    VALUES('$name','$slug','$description','$meta_title','$meta_description','$meta_keyword','$status','$popular','$filename')";
    $cate_query_run = mysqli_query($con, $cate_query);
    if ($cate_query_run) {

        move_uploaded_file($_FILES['image']['tmp_name'], $path . '/' . $filename);

        redirect("add-category.php", "Category added successfully.");
    } else {
        redirect("add-category.php", "Something went wrong");
    }
} else if (isset($_POST["update_category_btn"])) {
    $category_id = $_POST["category_id"];
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $slug = mysqli_real_escape_string($con, $_POST['slug']);
    $description = mysqli_real_escape_string($con, $_POST['description']);
    $meta_title = mysqli_real_escape_string($con, $_POST['meta_title']);
    $meta_description = mysqli_real_escape_string($con, $_POST['meta_description']);
    $meta_keyword = mysqli_real_escape_string($con, $_POST['meta_keyword']);
    $status = isset($_POST['status']) ? '1' : '0';
    $popular = isset($_POST['popular']) ? '1' : '0';

    $new_image = $_FILES['image']['name'];
    $old_image = $_POST['old_image'];

    if ($new_image != "") {
        // $update_filename = $new_image;
        $image_ext = pathinfo($new_image, PATHINFO_EXTENSION);
        $update_filename = time() . "." . $image_ext;
    } else {
        $update_filename = $old_image;
    }

    $path = "../uploads";

    $update_query = "UPDATE categories SET name='$name',slug='$slug',description='$description',meta_title='$meta_title',meta_description='$meta_description',meta_keyword='$meta_keyword',status='$status',popular='$popular',image='$update_filename' WHERE id='$category_id' ";

    $update_query_run = mysqli_query($con, $update_query);

    if ($update_query_run) {
        if ($_FILES['image']['name'] != "") {
            move_uploaded_file($_FILES["image"]["tmp_name"], $path . '/' . $update_filename);
            if (file_exists("../uploads/" . $old_image)) {
                unlink("../uploads/" . $old_image);
            }
        }
        redirect("edit-category.php?id=$category_id", "Category updated successfully");
    } else {
        redirect("edit-category.php?id=$category_id", "Something went wrong!");
    }
} else if (isset($_POST['delete_category_btn'])) {
    $category_id = mysqli_real_escape_string($con, $_POST['category_id']);

    $category_query = "SELECT * FROM categories WHERE id='$category_id' ";
    $category_query_run = mysqli_query($con, $category_query);
    $category_data = mysqli_fetch_array($category_query_run);
    $image = $category_data['image'];

    $delete_query = "DELETE FROM categories WHERE id='$category_id' ";
    $delete_query_run = mysqli_query($con, $delete_query);

    if ($delete_query_run) {
        if (file_exists("../uploads/" . $image)) {
            unlink("../uploads/" . $image);
        }
        redirect("category.php?id=$category_id", "Category deleted successfully");
    } else {
        redirect("category.php?id=$category_id", "Something went wrong!");
    }
} else if (isset($_POST["add_product_btn"])) {
    $category_id = $_POST['category_id'];
    $name =  mysqli_real_escape_string($con, $_POST['name']);
    $slug =  mysqli_real_escape_string($con, $_POST['slug']);
    $small_description = mysqli_real_escape_string($con, $_POST['small_description']);
    $description =  mysqli_real_escape_string($con, $_POST['description']);
    $original_price =  $_POST['original_price'];
    $selling_price =  $_POST['selling_price'];
    $qty =  $_POST['qty'];
    $meta_title =  mysqli_real_escape_string($con, $_POST['meta_title']);
    $meta_description =  mysqli_real_escape_string($con, $_POST['meta_description']);
    $meta_keyword =  mysqli_real_escape_string($con, $_POST['meta_keyword']);
    $status = isset($_POST['status']) ? '1' : '0';
    $trending = isset($_POST['trending']) ? '1' : '0';


    $image = $_FILES['image']['name'];
    $path = "../uploads";

    $image_ext = pathinfo($image, PATHINFO_EXTENSION);
    $filename = time() . "." . $image_ext;

    if ($name != "" && $slug != "" && $description != "") {
        $product_query = "INSERT INTO products 
        (category_id, name, slug, small_description, description, original_price, selling_price, qty,
        meta_title, meta_description, meta_keyword, status, trending, image)
        VALUES ('$category_id', '$name', '$slug', '$small_description', '$description', '$original_price',
        '$selling_price', '$qty', '$meta_title', '$meta_description', '$meta_keyword', '$status', '$trending', '$filename')";

        $product_query_run = mysqli_query($con, $product_query);

        if (!$product_query_run) {
            die("Query Failed: " . mysqli_error($con));
        }


        if ($product_query_run) {

            move_uploaded_file($_FILES['image']['tmp_name'], $path . '/' . $filename);

            redirect("add-products.php", "Product added successfully.");
        } else {
            redirect("add-products.php", "Something went wrong");
        }
    } else {
        redirect("add-products.php", "All fields are needed");
    }
} else if (isset($_POST['update_product_btn'])) {

    $product_id = $_POST['product_id'];
    $category_id = $_POST['category_id'];
    $name =  mysqli_real_escape_string($con, $_POST['name']);
    $slug =  mysqli_real_escape_string($con, $_POST['slug']);
    $small_description = mysqli_real_escape_string($con, $_POST['small_description']);
    $description = mysqli_real_escape_string($con, $_POST['description']);

    $original_price =  $_POST['original_price'];
    $selling_price =  $_POST['selling_price'];
    $qty =  $_POST['qty'];
    $meta_title =  mysqli_real_escape_string($con, $_POST['meta_title']);
    $meta_description =  mysqli_real_escape_string($con, $_POST['meta_description']);
    $meta_keyword =  mysqli_real_escape_string($con, $_POST['meta_keyword']);
    $status = isset($_POST['status']) ? '1' : '0';
    $trending = isset($_POST['trending']) ? '1' : '0';


    $image = $_FILES['image']['name'];
    $path = "../uploads";

    $image_ext = pathinfo($image, PATHINFO_EXTENSION);
    $filename = time() . "." . $image_ext;

    $new_image = $_FILES['image']['name'];
    $old_image = $_POST['old_image'];

    if ($new_image != "") {
        // $update_filename = $new_image;
        $image_ext = pathinfo($new_image, PATHINFO_EXTENSION);
        $update_filename = time() . "." . $image_ext;
    } else {
        $update_filename = $old_image;
    }

    $update_product_query = "UPDATE products SET category_id='$category_id',name='$name',slug='$slug',small_description='$small_description',description='$description',original_price='$original_price',
    selling_price='$selling_price',qty='$qty',meta_title='$meta_title',meta_description='$meta_description',meta_keyword='$meta_keyword',
    status='$status',trending='$trending',image='$update_filename' WHERE id='$product_id'";

    $update_product_query_run = mysqli_query($con, $update_product_query);


    if ($update_product_query_run) {
        if ($_FILES['image']['name'] != "") {
            move_uploaded_file($_FILES["image"]["tmp_name"], $path . '/' . $update_filename);
            if (file_exists("../uploads/" . $old_image)) {
                unlink("../uploads/" . $old_image);
            }
        }
        redirect("edit_product.php?id=$product_id", "Product updated successfully");
    } else {
        redirect("edit_product.php?id=$product_id", "Something went wrong!");
    }
} else if(isset($_POST["delete_product_btn"])) {
    $product_id = mysqli_real_escape_string($con, $_POST['product_id']);

    $product_query = "SELECT * FROM products WHERE id='$product_id' ";
    $product_query_run = mysqli_query($con, $product_query);
    $product_data = mysqli_fetch_array($product_query_run);
    $image = $product_data['image'];

    $delete_query = "DELETE FROM products WHERE id='$product_id' ";
    $delete_query_run = mysqli_query($con, $delete_query);

    if ($delete_query_run) {
        
        if (file_exists("../uploads/" . $image)) {
            unlink("../uploads/" . $image);
        }
        // redirect("products.php?id=$category_id", "Product deleted successfully");
        echo 200;
    } else {
        // redirect("products.php?id=$category_id", "Something went wrong!");
        echo 500;
    }
}else if(isset($_POST['update_order_btn'])){
    $tracking_no = mysqli_real_escape_string($con, $_POST['tracking_no']);
    $order_status = mysqli_real_escape_string($con, $_POST['order_status']);

    $update_query = "UPDATE orders SET status='$order_status' WHERE tracking_no='$tracking_no'";
    $update_query_run = mysqli_query($con, $update_query);

    redirect("view-order.php?t=$tracking_no","Order status updated successfully.");
}
else {
    header('Location:../index.php');
}
