<?php
// Kiểm tra các PDO Driver đang có
// print_r(PDO::getAvailableDrivers());

$database = __DIR__ . "/data/student_db.sqlite";
try {
    $dsn = "sqlite:$database";
    $conn = new PDO($dsn);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Kết nối SQLite thành công!";
    // Truy vấn dữ liệu
    $sql = "SELECT * FROM students";
    $stmt = $conn->query($sql);
    // Đọc và hiển thị dữ liệu
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
    print_r($students);
} catch (PDOException $e) {
    echo "Lỗi: " . $e->getMessage();
} finally {
    $stmt = null;
    $conn = null;
}
?>
