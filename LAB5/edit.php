<?php
require_once __DIR__ . "/dao/StudentDAOPDO.php";

$title = "Sửa sinh viên";
$message = "";
$student = null;
$id = (int)($_GET["id"] ?? 0);

try {
    $studentDAO = new StudentDAOPDO();
    $student = $studentDAO->getById($id);

    if ($student !== null && $_SERVER["REQUEST_METHOD"] === "POST") {
        $student->studentCode = trim($_POST["studentCode"] ?? "");
        $student->fullName = trim($_POST["fullname"] ?? "");
        $student->phone = trim($_POST["phone"] ?? "") !== "" ? trim($_POST["phone"]) : null;
        $student->gender = ($_POST["gender"] ?? "") === "Nữ" ? "Nữ" : "Nam";

        if ($student->studentCode === "" || $student->fullName === "") {
            $message = "Mã sinh viên và họ tên không được để trống.";
        } else {
            $studentDAO->update($student);
            header("Location: index.php");
            exit;
        }
    }
} catch (PDOException $e) {
    $message = ($e->errorInfo[1] ?? 0) === 1062
        ? "Mã sinh viên đã tồn tại."
        : "Lỗi: " . $e->getMessage();
}

require_once __DIR__ . "/includes/header.php";
if ($student !== null) {
    require_once __DIR__ . "/includes/student_form.php";
} else { ?>
    <main class="container my-5">
        <div class="alert alert-warning"><?= htmlspecialchars($message ?: "Không tìm thấy sinh viên") ?></div>
        <a href="index.php" class="btn btn-secondary">Quay lại</a>
    </main>
<?php }
require_once __DIR__ . "/includes/footer.php";
?>
