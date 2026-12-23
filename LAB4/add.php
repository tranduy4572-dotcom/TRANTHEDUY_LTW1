<?php
require_once __DIR__ . "/dao/StudentDAO.php";
require_once __DIR__ . "/includes/header.php";

$studentDAO = new StudentDAO();
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $student = new Student(
        trim($_POST["studentCode"] ?? ""),
        trim($_POST["fullname"] ?? ""),
        trim($_POST["phone"] ?? "") !== "" ? trim($_POST["phone"]) : null,
        $_POST["gender"] ?? "Nam"
    );

    if ($studentDAO->insert($student)) {
        header("Location: index.php");
        exit;
    }

    $message = "Thêm sinh viên thất bại. Hãy kiểm tra mã sinh viên đã tồn tại chưa.";
}
?>

<div class="container mt-4">
    <h2>Thêm sinh viên</h2>
    <?php if ($message !== ""): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?></div>
    <?php endif; ?>

    <form method="post" action="add.php">
        <div class="mb-3">
            <label for="studentCode" class="form-label">Mã sinh viên</label>
            <input id="studentCode" type="text" name="studentCode" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="fullname" class="form-label">Họ và tên</label>
            <input id="fullname" type="text" name="fullname" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="phone" class="form-label">Số điện thoại</label>
            <input id="phone" type="text" name="phone" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label d-block">Giới tính</label>
            <div class="form-check">
                <input id="genderMale" class="form-check-input" type="radio" name="gender" value="Nam" checked>
                <label for="genderMale" class="form-check-label">Nam</label>
            </div>
            <div class="form-check">
                <input id="genderFemale" class="form-check-input" type="radio" name="gender" value="Nữ">
                <label for="genderFemale" class="form-check-label">Nữ</label>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Lưu</button>
        <a href="index.php" class="btn btn-secondary">Quay lại</a>
    </form>
</div>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
