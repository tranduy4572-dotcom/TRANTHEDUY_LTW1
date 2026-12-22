<?php
require_once __DIR__ ."/dao/StudentDAO.php";
$student = new $studentDAO();
$message ="";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $student = new Student(
        $_POST["studentCode"],
        $_POST["fullname"],
        $_POST["phone"],
        $_POST["gender"],
    )
};
if($studentDAO->insert($student)){
    header("Location: index.php");
    exit;
}
else{
    $message = "Thêm sinh viên thất bại";
}
?>

<div class="container mt-4">
    <h2>Thêm sinh viên</h2>
    <?php if(isset($message)){?>
        <div class = "alert alert-danger"><?=$message?> </div>
    <?php } ?>
</div>
<from method = "post">
    <div class ="mb-3">
        <label>Mã sinh viên</label>
        <input type="text" name="studentCode" class="from-control" require>
    </div>
      <div class ="mb-3">
        <label>Họ và tên</label>
        <input type="text" name="fullname" class="from-control" require>
    </div>
      <div class ="mb-3">
        <label>Sô điện thoại</label>
        <input type="text" name="phone" class="from-control" require>
    </div>
      <div class ="mb-3">
        <label>giới tính</label>
        <input type="radio" name="gender" value="Nam" checked>
        <label class="from-check-label">Nam</label>
    </div>
</from>
