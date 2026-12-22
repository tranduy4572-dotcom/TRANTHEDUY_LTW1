<?php
require_once __DIR__ . "/dao/StudentDAO.php";
require_once __DIR__ . "/includes/header.php";
?>
<?php
$studentDAO = new StudentDAO();
if (!isset($_GET["id"])) {
    header("Location : index.php");
    exit;
}
$id = (int)$_GET["id"];
$student = $studentDAO->getByID($id);
?>
<main class="container my-5">
    <section class="mb-5">
        <?php 
        if($student == null) {?>
            <div class="alert alert-warning">
            không tìm thấy sinh viên
            </div>
            
       <?php }
        else {?>
        <h2 class = "mb-4"> Chi tiết sinh viên </h2>
        <table class="table table-bordered">
            <tr>
                <th width="200"> Mã sinh viên</th>
                <td><?= $student->studentCode ?></td>
            </tr>
            <tr>
                <th width="200"> Họ và tên</th>
                <td><?= $student->fullName ?></td>
            </tr>
            <tr>
                <th width="200"> số điện thoại</th>
                <td><?= $student->phone ?></td>
            </tr>
            <tr>
                <th width="200">Giới tính</th>
                <td><?= $student->gender ?></td>
            </tr>
        </table>
        <?php }?>
        <a href="index.php" class="btn btn-secondary">Quay lại</a>

    </section>
</main>
<?php require_once __DIR__ . "/includes/footer.php"; ?> 