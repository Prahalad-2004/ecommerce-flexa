<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("../functions/userFunction.php");
include("../includes/header.php");
include("../authenticate.php");
// include("../config/dbcon.php");
include(__DIR__ . '/../config/dbcon.php');

?>
<div class="py-3 bg-primary">
    <div class="container">
        <h6 class="text-white">
            <a href="index.php" class="text-white text-decoration-none">Home /</a>
            <a href="my-orders.php" class="text-white text-decoration-none">My Orders </a>
        </h6>
    </div>
</div>
<div class="py-5">

    <div class="container">
        <div class=" ">
            <div class="row ">
                <div class="col-md-12">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Tracking No</th>
                                <th>Price</th>
                                <th>Date</th>
                                <th>View</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $orders = getOrders();
                                if (mysqli_num_rows($orders)) {
                                    foreach ($orders as $item) {
                                ?>
                                    <tr>
                                        <td><?= $item['id'] ?></td>
                                        <td><?= $item['tracking_no'] ?></td>
                                        <td><?= $item['total_price'] ?></td>
                                        <td><?= $item['created_at'] ?></td>
                                        <td>
                                            <a href="../view-order.php?t=<?= $item['tracking_no'] ?>" class="btn btn-primary text-decoration-none">View details</a>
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

<?php include("../includes/footer.php"); ?>