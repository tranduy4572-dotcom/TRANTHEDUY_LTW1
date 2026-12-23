<?php
$host = "localhost";
$port = 3306;
$database = "students"; // tên DB
$username = "root";
$password = "";
try {
    $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";
    $conn = new PDO($dsn, $username, $password);
    // ATTR_ERRMODE: thuộc tính quy định PDO báo lỗi theo kiểu nào
    // ERRMODE_EXCEPTION: có lỗi thì ném PDOException để catch bắt được
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Kết nối MySQL thành công!";
    $sql = "SELECT * FROM students";
    $stmt = $conn->query($sql); // thực thi câu lệnh SQL, trả về đối tượng PDOStatement
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC); // đọc toàn bộ dữ liệu còn lại trong tập kết quả
    print_r($students);
} catch (PDOException $e) {
    echo "Lỗi: " . $e->getMessage();
} finally {
    // PDO không có close(), gán null để giải phóng Statement và đóng kết nối
    $stmt = null;
    $conn = null;
}
?>
