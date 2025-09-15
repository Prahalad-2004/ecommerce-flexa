<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<!-- <body>
  <nav class="navbar navbar-light bg-light mb-4 rounded-3">
    <li class="nav-item dropdown">
      <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
        <?= $_SESSION['auth_user']['name']; ?>
      </a>
      <ul class="dropdown-menu">
        <li><a class="dropdown-item" href="functions/my-orders.php">View orders</a></li>
        <li><a class="dropdown-item" href="#">Another action</a></li>
        <li><a class="dropdown-item" href="logout.php">Logout</a></li>
      </ul>
    </li>
  </nav>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body> -->


<body>
  
  <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm rounded-3 px-4 py-3 mb-4 sticky-top">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold text-primary" href="#">MyStore</a>
      <div class="collapse navbar-collapse justify-content-end " id="navbarUser">
        <a class="nav-link fw-medium text-dark bg-warning rounded px-3 py-2" href="#" role="button" aria-expanded="false">
          👤 <?= $_SESSION['auth_user']['name']; ?>
        </a>
      </div>
    </div>
  </nav>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>