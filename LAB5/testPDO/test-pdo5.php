<?php
$server = "localhost\\SQLEXPRESS"; // tên máy\tên instance, xem ở màn hình đăng nhập của SSMS
$database = "student_db";
// Để null cả hai: đăng nhập bằng tài khoản Windows đang chạy Apache.
// Dùng tài khoản SQL Server thì điền tên và mật khẩu vào đây.
$username = null;
$password = null;

try {
    if (!in_array("sqlsrv", PDO::getAvailableDrivers())) {
        throw new PDOException("chưa có driver pdo_sqlsrv (PHP " . PHP_VERSION
            . (PHP_ZTS ? ", TS" : ", NTS") . (PHP_INT_SIZE === 8 ? ", x64" : ", x86")
            . "). Cách cài: xem LAB5/README.md");
    }
    // TrustServerCertificate: SQL Server trên máy cá nhân dùng chứng chỉ tự ký
    $dsn = "sqlsrv:Server=$server;Database=$database;TrustServerCertificate=true";
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Kết nối SQL Server thành công";
} catch (PDOException $e) {
    echo "Kết nối SQL Server thất bại: " . $e->getMessage();
} finally {
    $conn = null;
}
?>
