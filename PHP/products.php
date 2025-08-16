<?php
/**
 * File: products.php
 * Chức năng:
 * - Tạo sẵn danh sách sản phẩm mẫu và lưu vào bảng products
 * - Xoá toàn bộ bảng trước khi chèn (reset)
 * - Xuất thông báo text đơn giản, không trả JSON
 */

// Thiết lập kiểu phản hồi là HTML thuần (thân thiện)
header('Content-Type: text/html; charset=utf-8');

// Thông tin kết nối database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mocnhien_db";

// Tạo kết nối
$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    echo "Kết nối CSDL thất bại: " . $conn->connect_error;
    exit;
}

// Tạo bảng products nếu chưa có
$conn->query("CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255),
    category VARCHAR(255),
    weight VARCHAR(100),
    price INT,
    quantity INT DEFAULT 0
)");

// Danh sách sản phẩm mẫu (cố định)
$products = [
    ['Hồng trà Mộc Nhiên', 'Trà', '100g', 55000, 100],
    ['Trà ô long Mộc Nhiên', 'Trà', '150g', 186000, 100],
    ['Trà xanh Mộc Nhiên', 'Trà', '100g', 72000, 100],
    ['Trà sencha hoa cúc', 'Trà', '82g', 107000, 100],
    ['Trà sencha hoa hồng', 'Trà', '86g', 109000, 100],
    ['Trà sencha hoa lài', 'Trà', '80g', 105000, 100],
    ['Cam sấy dẻo', 'Hoa quả sấy', '200g', 97000, 100],
    ['Chanh dây sấy dẻo', 'Hoa quả sấy', '225g', 91000, 100],
    ['Đu đủ sấy dẻo', 'Hoa quả sấy', '200g', 75000, 100],
    ['Hồng sấy dẻo', 'Hoa quả sấy', '300g', 151000, 100],
    ['Mận sấy dẻo', 'Hoa quả sấy', '250g', 79000, 100],
    ['Bưởi sấy dẻo', 'Hoa quả sấy', '200g', 76000, 100],
    ['Bò khô xé sợi', 'Món khô', '110g', 112000, 100],
    ['Cá cơm sấy giòn', 'Món khô', '135g', 83000, 100],
    ['Khô gà lá chanh', 'Món khô', '100g', 54000, 100],
    ['Mực khô xé sợi', 'Món khô', '70g', 61000, 100],
    ['Mực sốt phomai', 'Món khô', '140g', 162000, 100],
    ['Tôm rim rau củ', 'Món khô', '130g', 113000, 100],
];

// Xoá toàn bộ dữ liệu bảng trước khi nhập mới
// Tắt kiểm tra FOREIGN KEY tạm thời
$conn->query("SET FOREIGN_KEY_CHECKS=0");
// Truncate bảng products
$conn->query("TRUNCATE TABLE products");
// Bật lại kiểm tra FOREIGN KEY
$conn->query("SET FOREIGN_KEY_CHECKS=1");

// Chuẩn bị câu lệnh INSERT để thêm từng sản phẩm
$stmt = $conn->prepare("INSERT INTO products (name, category, weight, price, quantity) VALUES (?, ?, ?, ?, ?)");

// Chèn từng sản phẩm vào bảng
foreach ($products as $p) {
    $stmt->bind_param("sssii", $p[0], $p[1], $p[2], $p[3], $p[4]);
    $stmt->execute();
}

// Đóng statement và kết nối
$stmt->close();
$conn->close();

// In ra thông báo cuối cùng (text thuần)
echo "Danh sách sản phẩm đã được khởi tạo và cập nhật thành công!";
?>
