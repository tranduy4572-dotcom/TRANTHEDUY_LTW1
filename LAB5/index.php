<?php
require_once __DIR__ ."/includes/header.php";
// Sử dụng MySQLi (Lab 04)
// require_once __DIR__ ."/dao/StudentDAO.php";
// $studentDAO = new StudentDAO();
// $students = $studentDAO->getALL();

// Sử dụng PDO (Lab 05)
require_once __DIR__ ."/dao/StudentDAOPDO.php";

$students = [];
$error = "";
try {
    $studentDAO = new StudentDAOPDO();
    $students = $studentDAO->getAll();
} catch (PDOException $e) {
    $error = "Lỗi: " . $e->getMessage();
}
?>
<main class="container my-5">
    <section class="mb-5">
        <div class="d-flex justify-content-between mb-3">
            <h4>Danh sách sinh viên </h4>
            <a href="add.php" class="btn btn-primary">Thêm sinh viên</a>
        </div>
        <?php if ($error !== "") { ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php } ?>
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>STT</th>
                    <th>Mã SV</th>
                    <th>Họ và tên</th>
                    <th>Điện thoại</th>
                    <th>Giới tính</th>
                    <th width ="180">Thao Tác</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                foreach( $students as $key => $student ){
                ?>
                <tr>
                    <td><?= ($key+1) ?></td>
                    <td><?= htmlspecialchars($student->studentCode) ?></td>
                    <td><?= htmlspecialchars($student->fullName) ?></td>
                    <td><?= htmlspecialchars($student->phone ?? "") ?></td>
                    <td><?= htmlspecialchars($student->gender) ?></td>
                    <td>
                        <a href="detail.php?id=<?= $student->id; ?>" class="btn btn-info btn-sm">Chi tiết</a>
                        <a href="edit.php?id=<?= $student->id; ?>" class ="btn btn-warning btn-sm">Sửa</a>
                        <form method="post" action="delete.php" class="d-inline"
                              onsubmit="return confirm('Bạn có chắc muốn xóa sinh viên này?')">
                            <input type="hidden" name="id" value="<?= $student->id; ?>">
                            <button class="btn btn-danger btn-sm">Xóa</button>
                        </form>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </section>
</main>
<?php 
require_once __DIR__ ."/includes/footer.php";
?>