<?php
// Sử dụng MySQLi (Lab 04)
// require_once __DIR__ . "/dao/StudentDAO.php";
// $studentDAO = new StudentDAO();
// $student = $studentDAO->getByID($id);

// Sử dụng PDO (Lab 05)
require_once __DIR__ . "/dao/StudentDAOPDO.php";

if (!isset($_GET["id"])) {
    header("Location: index.php");
    exit;
}
$id = (int)$_GET["id"];
$student = null;
$message = "Không tìm thấy sinh viên";
try {
    $studentDAO = new StudentDAOPDO();
    $student = $studentDAO->getById($id);
} catch (PDOException $e) {
    $message = "Lỗi: " . $e->getMessage();
}

require_once __DIR__ . "/includes/header.php";
?>
<main class="container my-5">
    <section class="mb-5">
        <?php 
        if($student == null) {?>
            <div class="alert alert-warning">
            <?= htmlspecialchars($message) ?>
            </div>
            
       <?php }
        else {?>
        <h2 class = "mb-4"> Chi tiết sinh viên </h2>
        <table class="table table-bordered">
            <tr>
                <th width="200"> Mã sinh viên</th>
                <td><?= htmlspecialchars($student->studentCode) ?></td>
            </tr>
            <tr>
                <th width="200"> Họ và tên</th>
                <td><?= htmlspecialchars($student->fullName) ?></td>
            </tr>
            <tr>
                <th width="200"> số điện thoại</th>
                <td><?= htmlspecialchars($student->phone ?? "") ?></td>
            </tr>
            <tr>
                <th width="200">Giới tính</th>
                <td><?= htmlspecialchars($student->gender) ?></td>
            </tr>
        </table>
        <?php }?>
        <a href="index.php" class="btn btn-secondary">Quay lại</a>

    </section>
</main>
<?php require_once __DIR__ . "/includes/footer.php"; ?> 