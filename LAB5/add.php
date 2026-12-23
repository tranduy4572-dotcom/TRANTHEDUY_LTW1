<?php
// Sử dụng MySQLi (Lab 04)
// require_once __DIR__ . "/dao/StudentDAO.php";
// $studentDAO = new StudentDAO();

// Sử dụng PDO (Lab 05)
require_once __DIR__ . "/dao/StudentDAOPDO.php";

$title = "Thêm sinh viên";
$message = "";
$student = new Student("", "", null, "Nam");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $student = new Student(
        trim($_POST["studentCode"] ?? ""),
        trim($_POST["fullname"] ?? ""),
        trim($_POST["phone"] ?? "") !== "" ? trim($_POST["phone"]) : null,
        ($_POST["gender"] ?? "") === "Nữ" ? "Nữ" : "Nam"
    );

    if ($student->studentCode === "" || $student->fullName === "") {
        $message = "Mã sinh viên và họ tên không được để trống.";
    } else {
        try {
            $studentDAO = new StudentDAOPDO();
            $studentDAO->insert($student);
            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            // 1062: trùng giá trị ở cột UNIQUE (studentcode)
            $message = ($e->errorInfo[1] ?? 0) === 1062
                ? "Mã sinh viên đã tồn tại."
                : "Lỗi: " . $e->getMessage();
        }
    }
}

require_once __DIR__ . "/includes/header.php";
require_once __DIR__ . "/includes/student_form.php";
require_once __DIR__ . "/includes/footer.php";
?>
