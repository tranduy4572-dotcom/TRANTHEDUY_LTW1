<?php
require_once __DIR__ . "/../models/Student.php";

$host = "localhost";
$port = 3306;
$database = "students";
$username = "root";
$password = "";

$keyword = trim($_GET["keyword"] ?? "");
$students = [];
$error = "";

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Cách 1 - Positional Parameter:
    //   $stmt = $conn->prepare("SELECT * FROM students WHERE fullname LIKE ?");
    //   $stmt->execute(["%$keyword%"]);
    // Cách 2 - Named Parameter (dùng cách này):
    $sql = "SELECT * FROM students WHERE fullname LIKE :keyword ORDER BY id";
    $stmt = $conn->prepare($sql);
    // Không nhập từ khóa thì thành "%%", khớp mọi tên nên ra toàn bộ danh sách
    $stmt->execute([":keyword" => "%$keyword%"]);

    // Chuyển từng dòng thành đối tượng Student
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $student = new Student($row["studentcode"], $row["fullname"], $row["phone"], $row["gender"]);
        $student->id = (int)$row["id"];
        $student->createdAt = $row["created_at"];
        $students[] = $student;
    }
} catch (PDOException $e) {
    $error = "Lỗi: " . $e->getMessage();
} finally {
    $stmt = null;
    $conn = null;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tìm kiếm sinh viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<main class="container my-5">
    <h5 class="mb-3">DANH SÁCH SINH VIÊN</h5>

    <form method="get" class="d-flex gap-2 mb-3">
        <input type="search" name="keyword" class="form-control" placeholder="Nhập họ tên" aria-label="Họ tên"
               value="<?= htmlspecialchars($keyword) ?>">
        <button class="btn btn-primary text-nowrap">Tìm kiếm</button>
    </form>

    <?php if ($error !== "") { ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php } else { ?>
        <p>Tìm thấy <?= count($students) ?> sinh viên</p>
        <table class="table">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Mã SV</th>
                    <th>Họ tên</th>
                    <th>Điện thoại</th>
                    <th>Giới tính</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $key => $student) { ?>
                    <tr>
                        <td><?= $key + 1 ?></td>
                        <td><?= htmlspecialchars($student->studentCode) ?></td>
                        <td><?= htmlspecialchars($student->fullName) ?></td>
                        <td><?= htmlspecialchars($student->phone ?? "") ?></td>
                        <td><?= htmlspecialchars($student->gender) ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php } ?>
</main>
</body>
</html>
