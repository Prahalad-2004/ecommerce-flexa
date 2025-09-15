<?php
session_start();
include("functions/userFunction.php");

$items = getCartItems();
if (mysqli_num_rows($items) > 0) {
    foreach ($items as $citem) {
?>
    <div class="card product_data shadow-sm mb-3">
        <div class="row align-items-center">
            <div class="col-md-2">
                <img src="uploads/<?= $citem["image"]; ?>" alt="image" width="80px">
            </div>
            <div class="col-md-3">
                <h5><?= $citem["name"]; ?></h5>
            </div>
            <div class="col-md-3">
                <h5>Rs.<?= $citem["selling_price"]; ?></h5>
            </div>
            <div class="col-md-2">
                <input type="hidden" class="prodId" value="<?= $citem["prod_id"]; ?>">
                <div class="input-group mb-3" style="width:130px">
                    <button class="input-group-text decrement-btn updateQty">-</button>
                    <input type="text" class="form-control bg-white input-qty text-center" value="<?= $citem["prod_qty"]; ?>" readonly>
                    <button class="input-group-text increment-btn updateQty">+</button>
                </div>
            </div>
            <div class="col-md-2">
                <button class="btn btn-danger btn-sm deleteItem" value="<?= $citem['cid'] ?>">
                    <i class="fa fa-trash me-2"></i>Remove
                </button>
            </div>
        </div>
    </div>
<?php
    }
} else {
    echo "<h5>Your cart is empty</h5>";
}
?>
