<?php
session_start();
include("config/database.php");

// Lấy tên sản phẩm từ URL
$product_name = isset($_GET['name']) ? $_GET['name'] : '';

// Danh sách sản phẩm
$products = [
    "Cà phê đen - 500g"=>[
        "price"=>"20.000đ",
        "img"=>"ca-phe-den.jpeg",
        "description"=>"Cà phê đen nguyên chất, rang vừa, hương thơm đậm đà, thích hợp uống buổi sáng hoặc khi cần tỉnh táo."
    ],
    "Cà phê sữa - 500g"=>[
        "price"=>"25.000đ",
        "img"=>"ca-phe-sua.jpeg",
        "description"=>"Cà phê sữa pha sẵn, vị ngọt nhẹ, thơm mùi sữa và cà phê, thích hợp thưởng thức vào buổi chiều."
    ],
    "Bạc xĩu kem muối"=>[
        "price"=>"28.000đ",
        "img"=>"bac-xiu-kem-muoi.png",
        "description"=>"Thức uống độc đáo với cà phê, kem béo và chút muối tạo hương vị mới lạ và hấp dẫn."
    ],
    "Nâu đá"=>[
        "price"=>"22.000đ",
        "img"=>"nau-da.jpg",
        "description"=>"Cà phê nâu đá thơm ngon, hòa quyện vị cà phê đậm và sữa tươi, mát lạnh giải nhiệt ngày hè."
    ],
    "Trà đào cam sả"=>[
        "price"=>"30.000đ",
        "img"=>"tra-dao-cam-xa.jpg",
        "description"=>"Trà trái cây tươi, hòa quyện đào, cam và sả, thơm mát, giàu vitamin."
    ]
];

// Kiểm tra sản phẩm tồn tại
if(!isset($products[$product_name])){
    echo "<h2>Sản phẩm không tồn tại</h2>";
    exit;
}

$product = $products[$product_name];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title><?php echo $product_name; ?> | Thanh Hiền Coffee</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
body{ background:#f5f5f5; font-family:'Segoe UI',sans-serif; }
.product-detail{ background:white; padding:30px; border-radius:15px; box-shadow:0 5px 20px rgba(0,0,0,0.1); margin-top:30px; }
.product-detail img{ max-width:100%; border-radius:15px; }
.price{ color:#8B0000; font-size:22px; font-weight:bold; margin-top:10px; }
.description{ margin-top:15px; font-size:16px; }
.btn-cart, .btn-buy, .btn-back{ font-size:18px; padding:10px 25px; border:none; border-radius:10px; margin-top:20px; margin-right:15px; cursor:pointer; }
.btn-cart{ background:#8B0000; color:white; }
.btn-cart:hover{ background:#5c0000; color:white; }
.btn-buy{ background:#FFD700; color:#000; }
.btn-buy:hover{ background:#E6C200; color:#000; }
.btn-back{ background:#ccc; color:#000; }
.btn-back:hover{ background:#999; color:#000; }
</style>
</head>
<body>
<div class="container">
    <div class="product-detail row">
        <div class="col-md-6">
            <img src="images/<?php echo $product['img']; ?>" alt="<?php echo $product_name; ?>">
        </div>
        <div class="col-md-6">
            <h2><?php echo $product_name; ?></h2>
            <div class="price"><?php echo $product['price']; ?></div>
            <div class="description"><?php echo $product['description']; ?></div>

            <!-- Nút Thêm vào giỏ hàng -->
            <button type="button" class="btn-cart" id="btnAddCart"
        data-name="<?php echo $product_name; ?>"
        data-price="<?php echo $product['price']; ?>"
        data-img="<?php echo $product['img']; ?>">
    Thêm vào giỏ hàng
    </button>

            <!-- Nút Mua ngay -->
            <form method="POST" action="buy_now.php" style="display:inline-block;">
                <input type="hidden" name="name" value="<?php echo $product_name; ?>">
                <input type="hidden" name="price" value="<?php echo $product['price']; ?>">
                <input type="hidden" name="img" value="<?php echo $product['img']; ?>">
                <button type="submit" class="btn-buy">Mua ngay</button>
            </form>

            <!-- Nút Quay lại -->
            <button onclick="history.back();" class="btn-back">Quay lại</button>

        </div>
    </div>
</div>
</body>
<script>
document.getElementById('btnAddCart').addEventListener('click', function() {
    // Lấy dữ liệu sản phẩm
    let name = this.dataset.name;
    let price = this.dataset.price;
    let img = this.dataset.img;

    // Thêm vào session qua AJAX (tuỳ chọn, nếu bạn muốn)
    fetch('add_to_cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `name=${encodeURIComponent(name)}&price=${encodeURIComponent(price)}&img=${encodeURIComponent(img)}`
    })
    .then(response => response.text())
    .then(data => {
        // Hiển thị thông báo thành công
        let alertDiv = document.createElement('div');
        alertDiv.className = 'alert alert-success alert-dismissible fade show';
        alertDiv.innerHTML = `Đã thêm <strong>${name}</strong> vào giỏ hàng!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>`;
        document.querySelector('.container').prepend(alertDiv);
    })
    .catch(err => {
        alert('Có lỗi khi thêm vào giỏ hàng!');
        console.error(err);
    });
});
</script>
</html>