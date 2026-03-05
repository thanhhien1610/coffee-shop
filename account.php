<?php
session_start();
require("config/database.php");

if (!isset($_SESSION['user']) || !isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$page = isset($_GET['page']) ? $_GET['page'] : 'address';
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<meta charset="UTF-8">
<title>Tài khoản</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f3f3f3;
    font-family:'Segoe UI',sans-serif;
}

/* PROFILE BOX */
.profile-box{
    background:#d88b94;
    color:white;
    border-radius:20px;
    padding:40px;
    text-align:center;
}

.profile-circle{
    width:100px;
    height:100px;
    background:white;
    border-radius:50%;
    margin:0 auto 20px;
}

/* SIDEBAR */
.sidebar-menu{
    background:white;
    border-radius:15px;
    overflow:hidden;
    margin-top:20px;
}

.sidebar-menu a{
    display:block;
    padding:15px 20px;
    text-decoration:none;
    color:#333;
    border-bottom:1px solid #eee;
}

.sidebar-menu a.active{
    background:#d88b94;
    color:white;
}

.sidebar-menu a.logout{
    color:#d88b94;
    font-weight:600;
}

/* CONTENT BOX */
.section-box{
    background:white;
    border-radius:20px;
    padding:30px;
    margin-bottom:30px;
}

.section-title{
    font-size:22px;
    font-weight:700;
    margin-bottom:15px;
}

.link-add{
    color:#d88b94;
    text-decoration:none;
    font-weight:500;
}
</style>
</head>

<body>

<div class="container mt-5">
<div class="row">

<!-- LEFT COLUMN -->
<div class="col-md-4">

    <div class="profile-box">
        <div style="
    width:120px;
    height:120px;
    border-radius:50%;
    background:white;
    display:flex;
    align-items:center;
    justify-content:center;
    margin:0 auto 20px;
    border:5px solid rgba(255,255,255,0.6);
">
    <i class="bi bi-person-fill" style="font-size:60px;color:#c0c0c0;"></i>
</div>
        <h4>Khách hàng</h4>
        <p>Mã khách hàng: #<?php echo $_SESSION['user_id']; ?></p>
    </div>

    <div class="sidebar-menu">
        <a href="account.php?page=orders"
           class="<?php echo ($page=='orders')?'active':''; ?>">
           ĐƠN HÀNG
        </a>

        <a href="account.php?page=address"
           class="<?php echo ($page=='address')?'active':''; ?>">
           ĐỊA CHỈ
        </a>

        <a href="account.php?page=details"
           class="<?php echo ($page=='details')?'active':''; ?>">
           CHI TIẾT TÀI KHOẢN
        </a>

        <a href="logout.php" class="logout">
           ĐĂNG XUẤT
        </a>
    </div>

</div>

<!-- RIGHT COLUMN -->
<div class="col-md-8">

<?php if($page == "orders"){ ?>

    <div class="section-box">
        <div class="section-title">Đơn hàng</div>
        <p>Bạn chưa có đơn hàng nào.</p>
    </div>

<?php } elseif($page == "details"){ ?>

    <div class="section-box">
        <div class="section-title">Chi tiết tài khoản</div>
        <p>Tên: <?php echo $_SESSION['user']; ?></p>
        <p>Email: (chưa hiển thị)</p>
    </div>

<?php } else { ?>

    <div class="section-box">
        <p>Các địa chỉ dưới đây sẽ được sử dụng mặc định khi thanh toán.</p>
    </div>

    <div class="section-box">
        <div class="section-title">Địa chỉ thanh toán</div>
        <a href="#" class="link-add">Thêm địa chỉ thanh toán</a>
        <p class="mt-3">Bạn chưa thiết lập địa chỉ thanh toán.</p>
    </div>

    <div class="section-box">
        <div class="section-title">Địa chỉ giao hàng</div>
        <a href="#" class="link-add">Thêm địa chỉ giao hàng</a>
        <p class="mt-3">Bạn chưa thiết lập địa chỉ giao hàng.</p>
    </div>

<?php } ?>

</div>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>