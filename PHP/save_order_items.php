<?php
/**
 * File: save_order_items.php
 * Lưu chi tiết từng sản phẩm trong đơn hàng (order_items)
 * Giảm tồn kho sản phẩm trong bảng products
 * Có log debug (ghi file log_save_order_items.txt)
 */
header('Content-Type: text/html; charset=utf-8');

// Kết nối database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mocnhien_db";
$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    echo "Kết nối CSDL thất bại: " . $conn->connect_error;
    exit;
}

// Nhận dữ liệu JSON từ fetch
$json = file_get_contents("php://input");
$data = json_decode($json, true);

// Ghi log debug (xem PHP nhận gì)
file_put_contents("log_save_order_items.txt", $json . "\n", FILE_APPEND);

// Kiểm tra dữ liệu Kiểm tra xem trong mảng $data có tồn tại đồng thời 2 phần tử 'orderId' và 'items' hay không.
if (!isset($data['orderId'], $data['items']) || !is_array($data['items'])) {
    echo "Thiếu thông tin hoặc dữ liệu không hợp lệ!";
    exit;
}

$orderId = $data['orderId'];
$items = $data['items'];

// Tạo bảng order_items nếu chưa có
$conn->query("CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price INT NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
)");

// Lưu từng sản phẩm
foreach ($items as $item) {
    if (!isset($item['product_id'], $item['quantity'], $item['price'])) {
        continue; // Bỏ qua sp thiếu thông tin
    }

    // Lưu vào order_items
    $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiii", $orderId, $item['product_id'], $item['quantity'], $item['price']);
    $stmt->execute();
    $stmt->close();

    // Giảm tồn kho
    $stmt_update = $conn->prepare("UPDATE products SET quantity = quantity - ? WHERE id = ?");
    $stmt_update->bind_param("ii", $item['quantity'], $item['product_id']);
    $stmt_update->execute();
    $stmt_update->close();
}

// Đóng kết nối
$conn->close();

echo "Chi tiết sản phẩm trong đơn hàng đã được lưu thành công!";
?>
