<?php
$host = "localhost";
$port = 3306;
$database = "student"; // tên DB
$username = "root";
$password = "";
try {
    $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Kết nối MySQL thành công!";
    $sql = "SELECT * FROM students";
    $stmt = $conn->query($sql); //thuc thi cau lenh SQL tra ve doi tuong PDOStatement
    $student = $stmt->fetchAll(PDO::FETCH_ASSOC); //fetchALL doc toan bo du lieu con lai trong ap ket qua
    print_r($student);


} 
catch (PDOException $e) {
    echo "Kết nối thất bại: " . $e->getMessage();
}
finally {
    $stmt = null;
    $conn = null;
}
?>