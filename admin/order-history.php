<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("../middleware/adminMiddleware.php");
include("includes/header.php");

// include(__DIR__ . '/../config/dbcon.php');

?>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="text-white">Order History
                    <a href="orders.php" class="btn btn-warning float-end"><i class="fa fa-reply"></i> Back</a>
                    </h4>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>User</th>
                                <th>Tracking No</th>
                                <th>Price</th>
                                <th>Date</th>
                                <th>View</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $orders = getOrderHistory();
                                if (mysqli_num_rows($orders)) {
                                    foreach ($orders as $item) {
                                ?>
                                    <tr>
                                        <td><?= $item['id'] ?></td>
                                        <td><?= $item['name'] ?></td>
                                        <td><?= $item['tracking_no'] ?></td>
                                        <td><?= $item['total_price'] ?></td>
                                        <td><?= $item['created_at'] ?></td>
                                        <td>
                                            <a href="view-order.php?t=<?= $item['tracking_no'] ?>" class="btn btn-primary text-decoration-none">View details</a>
                                        </td>
                                    </tr>
                                <?php
                                    }
                                } else {
                                    ?>
                                        <tr>
                                            <td colspan="5">No data yet!</td>
                                        </tr>
                                    <?php
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("includes/footer.php"); ?>