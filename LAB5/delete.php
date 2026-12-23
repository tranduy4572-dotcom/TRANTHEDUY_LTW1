<?php
require_once __DIR__ . "/dao/StudentDAOPDO.php";

// Chỉ nhận POST: nếu xóa bằng link GET thì chỉ cần mở link là mất dữ liệu
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$message = "Không tìm thấy sinh viên";
try {
    $studentDAO = new StudentDAOPDO();
    if ($studentDAO->delete((int)($_POST["id"] ?? 0))) {
        header("Location: index.php");
        exit;
    }
} catch (PDOException $e) {
    $message = "Lỗi: " . $e->getMessage();
}

require_once __DIR__ . "/includes/header.php";
?>
<main class="container my-5">
    <div class="alert alert-danger"><?= htmlspecialchars($message) ?></div>
    <a href="index.php" class="btn btn-secondary">Quay lại</a>
</main>
<?php require_once __DIR__ . "/includes/footer.php"; ?>
