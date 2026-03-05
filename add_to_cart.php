<?php
session_start();

$name  = $_POST['name'];
$price = $_POST['price'];
$img   = $_POST['img'];

if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

if(isset($_SESSION['cart'][$name])){
    $_SESSION['cart'][$name]['qty'] += 1;
} else {
    $_SESSION['cart'][$name] = [
        "name"  => $name,
        "price" => $price,
        "img"   => $img,
        "qty"   => 1
    ];
}

echo "success";