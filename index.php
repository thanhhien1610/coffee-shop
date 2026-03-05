<?php
session_start();
include("config/database.php");
if(!isset($_SESSION['user']) && isset($_COOKIE['remember_user'])){
    
    $fullname = $_COOKIE['remember_user'];
    $sql = "SELECT * FROM users WHERE fullname='$fullname'";
    $result = mysqli_query($conn,$sql);
    $user = mysqli_fetch_assoc($result);

    if($user){
        $_SESSION['user'] = $user['fullname'];
        $_SESSION['user_id'] = $user['id'];
    }

}

/* ================= LOGIN ================= */
if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn,$sql);
    $user = mysqli_fetch_assoc($result);

    if($user && password_verify($password,$user['password'])){

        $_SESSION['user'] = $user['fullname'];
        $_SESSION['user_id'] = $user['id'];

        if(isset($_POST['remember'])){
            setcookie("remember_user", $user['fullname'], time() + (86400 * 30), "/");
        }

        header("Location: index.php");
        exit();

    } else {
        $login_error = "Sai email hoặc mật khẩu";
    }
}


/* ================= REGISTER ================= */
if(isset($_POST['register'])){
    $fullname = $_POST['reg_fullname'];
    $email = $_POST['reg_email'];
    $password = password_hash($_POST['reg_password'], PASSWORD_DEFAULT);

    mysqli_query($conn,"INSERT INTO users(fullname,email,password)
                        VALUES('$fullname','$email','$password')");

    $_SESSION['register_success'] = "Đăng ký thành công!";
    header("Location: index.php");
    exit();
}
$category = isset($_GET['category']) ? $_GET['category'] : '';
$cart_count = 0;
if(isset($_SESSION['cart'])){
    foreach($_SESSION['cart'] as $item){
        $cart_count += $item['qty'];
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Thanh Hiền Coffee</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>


<style>
body{ background:#f5f5f5; font-family:'Segoe UI',sans-serif; }
/* ===== CART SIDEBAR STYLE ===== */

.offcanvas{
    width:420px;
    border-radius:20px 0 0 20px;
}

.offcanvas-header{
    border-bottom:1px solid #eee;
    padding:20px;
}

.offcanvas-title{
    font-weight:600;
}

.offcanvas-body{
    padding:20px;
}

.offcanvas-body img{
    border-radius:10px;
}

.offcanvas-body .btn{
    border-radius:10px;
    padding:12px;
    font-weight:500;
}

.offcanvas-body .btn:first-of-type{
    background:#d88b94;
    color:white;
    border:none;
}

.offcanvas-body .btn:last-of-type{
    background:#8B0000;
    color:white;
    border:none;
}

/* HEADER */
.topbar{
    background:#4aa3d8;
    padding:20px 0;   /* giảm chiều cao */
    transition: all 0.3s ease;
}

/* Khi hover vào cả thanh */
.topbar:hover{
    background:white;
}

/* Đổi màu chữ khi hover */
.topbar:hover .logo,
.topbar:hover .menu a,
.topbar:hover .cart-icon,
.topbar:hover .user-icon,
.topbar:hover .text-white{
    color:black !important;
}

/* Hover menu item khi nền trắng */
.topbar:hover .menu a:hover{
    color:#4aa3d8 !important;
}
.logo{ font-size:24px; font-weight:700; }
.menu a{ 
    color:white; 
    margin:0 20px; 
    text-decoration:none; 
    font-weight:600;
    position:relative;
    text-transform: uppercase;   /* viết hoa */
    letter-spacing: 1px;         /* giãn chữ */
}
.menu a:hover{ color:#ffd700; }

.cart-icon, .user-icon{ position:relative; display:flex; align-items:center; color:white; margin-left:15px; text-decoration:none; }
.cart-icon:hover, .user-icon:hover{ color:#ffd700; }

.cart-badge{
    position:absolute;
    top:-8px;
    right:-10px;
    background:red;
    color:white;
    font-size:12px;
    padding:2px 6px;
    border-radius:50%;
}

/* SIDEBAR */
.sidebar{ background:white; border-radius:12px; overflow:hidden; }
.sidebar-title{ background:#8B0000; color:white; padding:15px; font-weight:bold; }
.sidebar ul{ list-style:none; padding:0; margin:0; }
.sidebar ul li{ border-bottom:1px solid #eee; }
.sidebar ul li a{ display:block; padding:14px 15px; text-decoration:none; color:#333; }
.sidebar ul li a:hover{ background:#f8f8f8; color:#8B0000; }

/* ===== BANNER SLIDER ===== */
.banner{
    width:100%;
    height:100vh;
    position:relative;
    overflow:hidden;
    border-radius:15px;
}

.slide{
    width:100%;
    height:100%;
    object-fit:cover;
    position:absolute;
    top:0;
    left:0;
    opacity:0;
    transition:opacity 1s ease-in-out;
}

.slide.active{
    opacity:1;
}

/* PRODUCT STYLE */

.product-card{
background:transparent;
border:none;
text-align:center;
padding-top:20px;
}
.image-box{
height:280px;
width:280px;
margin:auto;
display:flex;
align-items:flex-end;
justify-content:center;
background:#f7f2ea;
border-radius:50%;
position:relative;
overflow:hidden;
}

.image-box img{
height:260px;
width:auto;
object-fit:contain;
transition:0.35s;
}

.product-card:hover img{
transform:scale(1.12);
}


.product-title{
    font-size:18px;
    font-weight:700;
    margin-top:10px;
    color:#222;
}

.price{
    font-size:20px;
    color:#f26c3c;
    font-weight:700;
    margin-top:10px;
}

.product-category{
    font-size:14px;
    color:#777;
}

.btn-add{
    display:none;
}

.btn-heart{
    display:none;
}
/* CATEGORY MENU */

.category-menu{
text-align:center;
margin-top:60px;
}

.category-title{
font-size:40px;
font-weight:800;
color:#f26c3c;
margin-bottom:25px;
}

.category-list{
display:flex;
justify-content:center;
gap:50px;
}

.category-list a{
font-size:22px;
font-weight:700;
text-decoration:none;
color:black;
padding-bottom:6px;
border-bottom:3px solid transparent;
}

.category-list a:hover{
color:#f26c3c;
}

.category-list a.active{
border-bottom:3px solid black;
}
/* ===== RUNNING TEXT ===== */
.coffee-marquee{
    width:100%;
    background:#e9e2d8;
    overflow:hidden;
    padding:12px 0;
}

.marquee-track{
    display:flex;
    white-space:nowrap;
    animation: runText 15s linear infinite;
}

.marquee-track span{
    font-weight:700;
    font-size:14px;
    letter-spacing:2px;
    color:#6b4c3b;
    text-transform:uppercase;
    margin:0 30px;
}

@keyframes runText{
    0%{
        transform:translateX(100%);
    }
    100%{
        transform:translateX(-100%);
    }
}

@keyframes runText{
    0%{
        transform:translateX(100%);
    }
    100%{
        transform:translateX(-100%);
    }
}
/* SLIDER PRODUCT */
.productSwiper{
padding:40px 10px 80px;
position:relative;
}

.swiper-slide{
width:300px;
}

.swiper-button-next,
.swiper-button-prev{
width:45px;
height:45px;
background:white;
border-radius:50%;
box-shadow:0 4px 10px rgba(0,0,0,0.15);
color:black;
top:auto;
bottom:0;
}

.swiper-button-next::after,
.swiper-button-prev::after{
font-size:18px;
font-weight:bold;
}
.swiper-button-next{
right:45%;
}

.swiper-button-prev{
left:45%;
}
</style>
</head>

<body>

<!-- HEADER -->
<div class="topbar">
<div class="container d-flex align-items-center">
    <div class="logo">☕ Thanh Hiền Coffee</div>

<div class="menu d-flex align-items-center justify-content-center flex-grow-1">

        <a href="index.php">Trang chủ</a>
        <a href="#">MENU</a>
        <a href="#">Liên hệ</a>

        <!-- CART ICON -->
        <a href="#" class="cart-icon" data-bs-toggle="offcanvas" data-bs-target="#cartSidebar">
    <i class="bi bi-cart3" style="font-size:22px;"></i>
    <span class="cart-badge"><?php echo $cart_count; ?></span>
    </a>
        <!-- USER ICON -->
        <?php if(isset($_SESSION['user'])){ ?>
    <a href="account.php" class="user-icon">
        <i class="bi bi-person-circle" style="font-size:22px;"></i>
        <span class="ms-1"><?php echo $_SESSION['user']; ?></span>
    </a>
    <a href="logout.php" class="ms-2 text-white text-decoration-none">Đăng xuất</a>
    <?php } else { ?>
    <a href="#" 
   data-bs-toggle="modal" 
   data-bs-target="#authModal"
   class="ms-3 text-white text-decoration-none">
   Đăng nhập / Đăng ký
</a>
    <?php } ?>
    </div>
</div>
</div>

<!-- CONTENT -->
<div class="container-fluid p-0">
<div class="row g-0">



<div class="col-12">
    <div class="banner shadow">
    <img src="images/banner1.png" class="slide active">
    <img src="images/banner2.jpg" class="slide">
</div>
</div>
<div class="coffee-marquee">
    <div class="marquee-track">

        <span>THỬ LÀ MÊ, UỐNG LÀ GHIỀN</span>
        <span>●</span>
        <span>THỬ LÀ MÊ, UỐNG LÀ GHIỀN</span>
        <span>●</span>
        <span>THỬ LÀ MÊ, UỐNG LÀ GHIỀN</span>
        <span>●</span>
        <span>THỬ LÀ MÊ, UỐNG LÀ GHIỀN</span>

        <!-- lặp lại để chạy vô hạn -->
        <span>●</span>
        <span>THỬ LÀ MÊ, UỐNG LÀ GHIỀN</span>
        <span>●</span>
        <span>THỬ LÀ MÊ, UỐNG LÀ GHIỀN</span>

    </div>
</div>
<!-- CATEGORY MENU -->
<div class="category-menu text-center mt-5">

<h2 class="category-title">Thanh Hiền Coffee
</h2>

<div class="category-list">

<a href="index.php?category=caphe"
class="<?php echo ($category=='caphe') ? 'active' : ''; ?>">
CÀ PHÊ
</a>

<a href="index.php?category=tra"
class="<?php echo ($category=='tra') ? 'active' : ''; ?>">
TRÀ
</a>

</div>

</div>

<!-- PRODUCTS -->
<div class="container mt-5">

<div class="swiper productSwiper">

<div class="swiper-wrapper">

<?php
$products = [
["name"=>"Cà phê đen","price"=>20000,"img"=>"capheden.png","category"=>"caphe"],
["name"=>"Cà phê sữa","price"=>25000,"img"=>"caphesua.png","category"=>"caphe"],
["name"=>"Bạc xỉu kem muối","price"=>28000,"img"=>"bacxiukemmuoi.png","category"=>"caphe"],
["name"=>"Nâu đá","price"=>22000,"img"=>"nauda.png","category"=>"caphe"],
["name"=>"Americano Nóng","price"=>30000,"img"=>"Americanonong.png","category"=>"caphe"],
["name"=>"Caramel Mocha","price"=>35000,"img"=>"Caramelmocha.png","category"=>"caphe"],
["name"=>"Cà phê trứng","price"=>30000,"img"=>"caphetrung.png","category"=>"caphe"],
["name"=>"Trà đào cam sả","price"=>30000,"img"=>"tradaocamsa.png","category"=>"tra"]
];

foreach($products as $sp){
    if($category == '' || $category == $sp['category']){
?>

<div class="swiper-slide">

    <div class="product-card">

        <div class="image-box">
            <img src="images/<?php echo $sp['img']; ?>">
        </div>

        <div class="card-body text-center">

<div class="product-category">
<?php 
$categoryNames = [
"caphe" => "Cà phê",
"tra" => "Trà"
];

echo $categoryNames[$sp['category']];
?>
</div>

<a href="product_detail.php?name=<?php echo urlencode($sp['name']); ?>" 
class="product-title text-decoration-none">
<?php echo $sp['name']; ?>
</a>

<div class="price">
<?php echo number_format($sp['price'],0,',','.'); ?> đ
</div>

</div>

        <form class="add-to-cart-form">
            <input type="hidden" name="name" value="<?php echo $sp['name']; ?>">
            <input type="hidden" name="price" value="<?php echo $sp['price']; ?>">
            <input type="hidden" name="img" value="<?php echo $sp['img']; ?>">

            <button type="submit" class="btn-add">+</button>
        </form>

    </div>

</div>

<?php
    }
}
?>

</div>

<div class="swiper-button-prev"></div>
<div class="swiper-button-next"></div>

</div>
<!-- AUTH MODAL -->
<div class="modal fade" id="authModal" tabindex="-1">
<div class="modal-dialog modal-lg modal-dialog-centered">
<div class="modal-content p-4" style="border-radius:20px;">


<div class="row">

<!-- Đăng nhập -->
<div class="col-md-6 border-end">
<h4 class="mb-3">Đăng nhập</h4>
<?php if(isset($login_error)){ ?>
<div class="alert alert-danger"><?php echo $login_error; ?></div>
<?php } ?>

<?php if(isset($_SESSION['register_success'])){ ?>
<div class="alert alert-success">
<?php 
    echo $_SESSION['register_success']; 
    unset($_SESSION['register_success']);
?>
</div>
<?php } ?>
<form method="POST" autocomplete="off">
    <input type="email" name="email"
class="form-control mb-3"
placeholder="Email"
autocomplete="off"
required>

<input type="password" name="password"
class="form-control mb-3"
placeholder="Mật khẩu"
autocomplete="new-password"
required>
<div class="form-check mb-3">
    <input class="form-check-input" type="checkbox" name="remember" id="remember">
    <label class="form-check-label" for="remember">
        Lưu thông tin đăng nhập
    </label>
</div>
    <button name="login" class="btn w-100"
    style="background:#d88b94;color:white;">Đăng nhập</button>
    <div class="mt-2">
    <a href="#" class="text-decoration-none small">
      
    </a>
</div>
</form>
</div>

<!-- Đăng ký -->
<div class="col-md-6">
<h4 class="mb-3">Đăng ký</h4>

<form method="POST" autocomplete="off">

    <!-- input ẩn để Chrome autofill vào đây thay vì input thật -->
    <input type="text" style="display:none">
    <input type="password" style="display:none">

    <input type="text"
           name="reg_fullname"
           class="form-control mb-3"
           placeholder="Họ tên"
           autocomplete="off"
           required>

    <input type="email"
           name="reg_email"
           class="form-control mb-3"
           placeholder="Email"
           autocomplete="off"
           required>

    <input type="password"
       name="reg_password"
       class="form-control mb-3"
       placeholder="Mật khẩu"
       autocomplete="new-password"
       required>
    <p class="small text-muted">
Thông tin của bạn sẽ được sử dụng để quản lý tài khoản và theo 
<a href="#" class="text-decoration-none">Chính sách bảo mật</a> của chúng tôi.
</p>
    <button name="register"
            class="btn w-100"
            style="background:#d88b94;color:white;">
        Đăng ký
    </button>
</form>
</div>
</div>
</div>
</div>


<!-- CART SIDEBAR -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="cartSidebar">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title">🛒 Giỏ hàng của bạn</h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body" id="cartContent">

<?php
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
    <a href="remove.php?key=<?php echo $key; ?>" class="text-danger">✖</a>
</div>

<?php } ?>

<hr>
<h6>Tạm tính: 
<strong class="text-danger">
<?php echo number_format($total,0,',','.'); ?>đ
</strong>
</h6>

<a href="cart.php" class="btn btn-secondary w-100 mb-2">
    Xem giỏ hàng
</a>

<a href="checkout.php" class="btn btn-danger w-100">
    Thanh toán
</a>

<?php } ?>

  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function(){

    document.querySelectorAll(".add-to-cart-form").forEach(form => {

        form.addEventListener("submit", function(e){
            e.preventDefault();

            let formData = new FormData(this);

            fetch("add_to_cart.php", {
                method: "POST",
                body: formData
            })
            .then(res => res.text())
            .then(data => {

                if(data.trim() === "success"){

                    fetch("cart_sidebar.php")
                    .then(res => res.text())
                    .then(html => {

                        document.getElementById("cartContent").innerHTML = html;

                        var offcanvas = new bootstrap.Offcanvas(
                            document.getElementById('cartSidebar')
                        );
                        offcanvas.show();
                    });

                }

            });

        });

    });

});
</script>
<script>
let slides = document.querySelectorAll('.slide');
let index = 0;

setInterval(() => {
    slides[index].classList.remove('active');
    index = (index + 1) % slides.length;
    slides[index].classList.add('active');
}, 3000);
</script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
var swiper = new Swiper(".productSwiper", {
slidesPerView:4,
spaceBetween:30,
loop:true,

navigation:{
nextEl:".swiper-button-next",
prevEl:".swiper-button-prev"
},

breakpoints:{
0:{slidesPerView:1},
768:{slidesPerView:2},
992:{slidesPerView:3},
1200:{slidesPerView:4}
}
});
</script>
</body>
</html>