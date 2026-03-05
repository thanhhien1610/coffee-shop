<?php
session_start();
include("config/database.php");

if(!isset($_SESSION['user'])){
    echo "<script>alert('Bạn cần đăng nhập để thanh toán'); window.location='login.php';</script>";
    exit;
}

if(!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0){
    echo "<script>alert('Giỏ hàng trống!'); window.location='index.php';</script>";
    exit;
}

// Lưu đơn hàng vào lịch sử (bước nâng cấp sau)
$cart = $_SESSION['cart'];
$user = $_SESSION['user'];

foreach($cart as $item){
    $stmt = $conn->prepare("INSERT INTO order_history (user, product_name, price, img, quantity) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssi", $user, $item['name'], $item['price'], $item['img'], $item['quantity']);
    $stmt->execute();
    $stmt->close();
}

// Xóa giỏ hàng sau khi thanh toán
unset($_SESSION['cart']);

echo "<script>alert('Thanh toán thành công!'); window.location='index.php';</script>";
?>