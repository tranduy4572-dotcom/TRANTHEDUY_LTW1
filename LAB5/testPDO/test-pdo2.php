<?php 
$database = __DIR__ ."/database/students_DB.sqlite";
try {
    $dsn = "sqlite:$database";
    $conn = new PDO($dsn);
    $conn->setAttribute(PDO::ATTR_ERRMODE,
    PDO::ERRMODE_EXCEPTION);
    echo "Kết nối SQLite thành công";
} catch (PDOException $e) {
    echo "Lỗi: " . $e->getMessage();
} finally {
    $conn = null;
}
?>
?>