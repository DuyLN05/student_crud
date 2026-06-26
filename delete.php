<?php
require 'config/database.php';


// Kiểm tra phương thức request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}


// Lấy và xác thực ID
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);


if (!$id) {
    die('Invalid student ID.');
}


// Sửa tên bảng từ 'students' thành 'student'
$sql = "DELETE FROM student WHERE id = :id";


$stmt = $pdo->prepare($sql);


try {
    $stmt->execute([
        ':id' => $id
    ]);
} catch (PDOException $e) {
    // Tùy chọn: Xử lý lỗi nếu việc xóa thất bại (ví dụ: lỗi khóa ngoại)
    die("Lỗi khi xóa dữ liệu: " . $e->getMessage());
}


// Chuyển hướng về trang chủ sau khi xóa thành công
header('Location: index.php');
exit;
?>
