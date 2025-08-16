<?php
$servername = "localhost";
$username = "root"; // mặc định của XAMPP
$password = "";     // mặc định rỗng
$dbname = "mocnhien_db";

// Kết nối MySQL KHÔNG chỉ định database (vì chưa tạo)
$connect = new mysqli($servername, $username, $password);

// Kiểm tra kết nối
if ($connect->connect_error) {
    die("Không kết nối: " . $connect->connect_error);
    exit();
}

// Tạo CSDL nếu chưa có
$csdl = "CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if ($connect->query($csdl) === TRUE) {
    echo "Tạo CSDL thành công.<br>";
} else {
    echo "Lỗi khi tạo CSDL: " . $connect->error;
}

// Đóng kết nối ban đầu
$connect->close();

// Bây giờ kết nối lại vào CSDL vừa tạo
$connect = new mysqli($servername, $username, $password, $dbname);
if ($connect->connect_error) {
    die("Không kết nối CSDL: " . $connect->connect_error);
    exit();
}

echo "Đã kết nối tới CSDL";

?>

