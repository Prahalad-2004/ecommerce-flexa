<?php 
$page = substr($_SERVER['SCRIPT_NAME'],strrpos($_SERVER['SCRIPT_NAME'],'/')+1);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>sidebar</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css">
  <!-- Font Awesome CDN -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body>

<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-2 fixed-start ms-2  bg-gradient-dark" id="sidenav-main">
    <div class="sidenav-header">
      <a class="navbar-brand m-1" href=" https://demos.creative-tim.com/material-dashboard/pages/dashboard " target="_blank">

        <span class="ms-4 font-weight-bold text-white">Ecom Dashboard</span>
      </a>
    </div>
    <hr class="horizontal light mt-0 mb-2">
    <div class="collapse navbar-collapse  w-auto  max-height-vh-100" id="sidenav-collapse-main">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link text-white  <?= $page == "index.php"? 'active bg-gradient-primary':'' ?>" href="../admin/index.php">
            <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
              <i class="fa-solid fa-anchor"></i>
            </div>
            <span class="nav-link-text ms-1">Dashboard</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white <?= $page == "category.php"? 'active bg-gradient-primary':'' ?> " href="../admin/category.php">
            <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
            <i class="fa-solid fa-list"></i>
            </div>
            <span class="nav-link-text ms-1">All category</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white <?= $page == "add-category.php"? 'active bg-gradient-primary':'' ?> " href="../admin/add-category.php">
            <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
            <i class="fa-solid fa-plus"></i>
            </div>
            <span class="nav-link-text ms-1">Add category</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link text-white <?= $page == "products.php"? 'active bg-gradient-primary':'' ?>" href="../admin/products.php">
            <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
            <i class="fa-solid fa-truck-fast"></i>
            </div>
            <span class="nav-link-text ms-1">All products</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white <?= $page == "add-products.php"? 'active bg-gradient-primary':'' ?>" href="../admin/add-products.php">
            <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
            <i class="fa-solid fa-plus"></i>
            </div>
            <span class="nav-link-text ms-1">Add products</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white <?= $page == "orders.php"? 'active bg-gradient-primary':'' ?>" href="../admin/orders.php">
            <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
            <i class="fa-solid fa-table-cells"></i>
            </div>
            <span class="nav-link-text ms-1">Orders</span>
          </a>
        </li>
      </ul>
    </div>

    <div class="sidenav-footer position-absolute w-100 bottom-0 ">
      <div class="mx-3">
        <a class="btn bg-gradient-primary mt-4 w-100" href="../logout.php" type="button">Logout</a>
      </div>
    </div>
  </aside>

</body>

</html>