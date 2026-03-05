<?php
session_start();
$cart = $_SESSION['cart'] ?? [];
$total = 0;
?>

<?php if(empty($cart)){ ?>
    <p>Giỏ hàng đang trống</p>
<?php } else { ?>

<?php foreach($cart as $key => $item){ 
    $subtotal = $item['price'] * $item['qty'];
    $total += $subtotal;
?>

<div class="d-flex mb-3 border-bottom pb-2">
    <img src="images/<?php echo $item['img']; ?>" width="60" class="me-2">
    <div class="flex-grow-1">
        <div><?php echo $item['name']; ?></div>
        <small>Số lượng: <?php echo $item['qty']; ?></small><br>
        <strong><?php echo number_format($subtotal,0,',','.'); ?>đ</strong>
    </div>
</div>

<?php } ?>

<hr>
<h6>Tạm tính:
<strong class="text-danger">
<?php echo number_format($total,0,',','.'); ?>đ
</strong>
</h6>

<a href="cart.php" class="btn w-100 mb-2" 
style="background:#d88b94;color:white;">
    Xem giỏ hàng
</a>

<a href="checkout.php" class="btn w-100"
style="background:#8B0000;color:white;">
    Thanh toán
</a>

<?php } ?>