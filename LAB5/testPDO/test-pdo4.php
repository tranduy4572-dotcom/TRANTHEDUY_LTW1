<?php
require_once __DIR__ . "/../models/Student.php";

$host = "localhost";
$port = 3306;
$database = "students";
$username = "root";
$password = "";

$keyword = trim($_GET["keyword"] ?? "");
$students = [];
$form = null;       // khác null thì hiện form thêm / sửa
$error = "";

// Sau khi thêm, sửa, xóa xong thì chuyển trang kèm ?msg=... để F5 không gửi lại form
$messages = [
    "added"    => "Thêm sinh viên thành công",
    "updated"  => "Cập nhật sinh viên thành công",
    "deleted"  => "Xóa sinh viên thành công",
    "notfound" => "Không tìm thấy sinh viên"
];
$message = $messages[$_GET["msg"] ?? ""] ?? "";

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // ---------- Người dùng bấm Lưu hoặc Xóa ----------
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $action = $_POST["action"] ?? "";
        $id = (int)($_POST["id"] ?? 0);

        if ($action === "delete") {
            $stmt = $conn->prepare("DELETE FROM students WHERE id = :id");
            $stmt->execute([":id" => $id]);
            header("Location: test-pdo4.php?msg=" . ($stmt->rowCount() > 0 ? "deleted" : "notfound"));
            exit;
        }

        $phone = trim($_POST["phone"] ?? "");
        $form = new Student(
            trim($_POST["studentCode"] ?? ""),
            trim($_POST["fullName"] ?? ""),
            $phone === "" ? null : $phone,
            ($_POST["gender"] ?? "") === "Nữ" ? "Nữ" : "Nam"
        );
        $form->id = $id > 0 ? $id : null;

        if ($form->studentCode === "" || $form->fullName === "") {
            $error = "Mã sinh viên và họ tên không được để trống";
        } else {
            $params = [
                ":studentcode" => $form->studentCode,
                ":fullname"    => $form->fullName,
                ":phone"       => $form->phone,
                ":gender"      => $form->gender
            ];
            try {
                if ($form->id === null) {
                    $sql = "INSERT INTO students (studentcode, fullname, phone, gender, created_at)
                            VALUES (:studentcode, :fullname, :phone, :gender, NOW())";
                } else {
                    $sql = "UPDATE students
                            SET studentcode = :studentcode, fullname = :fullname, phone = :phone, gender = :gender
                            WHERE id = :id";
                    $params[":id"] = $form->id;
                }
                $stmt = $conn->prepare($sql);
                $stmt->execute($params);
                header("Location: test-pdo4.php?msg=" . ($form->id === null ? "added" : "updated"));
                exit;
            } catch (PDOException $e) {
                // 1062: trùng giá trị ở cột UNIQUE (studentcode)
                $error = ($e->errorInfo[1] ?? 0) === 1062
                    ? "Mã sinh viên đã tồn tại"
                    : "Lỗi: " . $e->getMessage();
            }
        }
    } elseif (($_GET["action"] ?? "") === "add") {
        $form = new Student("", "", null, "Nam");
    } elseif (($_GET["action"] ?? "") === "edit") {
        $stmt = $conn->prepare("SELECT * FROM students WHERE id = :id");
        $stmt->execute([":id" => (int)($_GET["id"] ?? 0)]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            header("Location: test-pdo4.php?msg=notfound");
            exit;
        }
        $form = new Student($row["studentcode"], $row["fullname"], $row["phone"], $row["gender"]);
        $form->id = (int)$row["id"];
    }

    // ---------- Danh sách và tìm kiếm (giữ từ test-pdo3) ----------
    $stmt = $conn->prepare("SELECT * FROM students WHERE fullname LIKE :keyword ORDER BY id");
    $stmt->execute([":keyword" => "%$keyword%"]);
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
    <title>Quản lý sinh viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<main class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">DANH SÁCH SINH VIÊN</h5>
        <a href="test-pdo4.php?action=add" class="btn btn-success">+ Thêm sinh viên</a>
    </div>

    <?php if ($message !== "") { ?>
        <div class="alert <?= $_GET["msg"] === "notfound" ? "alert-warning" : "alert-success" ?>"><?= $message ?></div>
    <?php } ?>
    <?php if ($error !== "") { ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php } ?>

    <?php if ($form !== null) { ?>
        <form method="post" action="test-pdo4.php" class="card card-body mb-4">
            <h6><?= $form->id === null ? "Thêm sinh viên" : "Sửa sinh viên" ?></h6>
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="id" value="<?= $form->id ?>">
            <div class="row g-3">
                <div class="col-md-3">
                    <label for="studentCode" class="form-label">Mã SV</label>
                    <input id="studentCode" name="studentCode" class="form-control" maxlength="20" required
                           value="<?= htmlspecialchars($form->studentCode) ?>">
                </div>
                <div class="col-md-4">
                    <label for="fullName" class="form-label">Họ tên</label>
                    <input id="fullName" name="fullName" class="form-control" maxlength="100" required
                           value="<?= htmlspecialchars($form->fullName) ?>">
                </div>
                <div class="col-md-3">
                    <label for="phone" class="form-label">Điện thoại</label>
                    <input id="phone" name="phone" type="tel" class="form-control" maxlength="20"
                           value="<?= htmlspecialchars($form->phone ?? "") ?>">
                </div>
                <div class="col-md-2">
                    <label for="gender" class="form-label">Giới tính</label>
                    <select id="gender" name="gender" class="form-select">
                        <option>Nam</option>
                        <option <?= mb_strtolower($form->gender) === "nữ" ? "selected" : "" ?>>Nữ</option>
                    </select>
                </div>
            </div>
            <div class="mt-3">
                <button class="btn btn-primary">Lưu</button>
                <a href="test-pdo4.php" class="btn btn-secondary">Hủy</a>
            </div>
        </form>
    <?php } ?>

    <form method="get" class="d-flex gap-2 mb-3">
        <input type="search" name="keyword" class="form-control" placeholder="Nhập họ tên" aria-label="Họ tên"
               value="<?= htmlspecialchars($keyword) ?>">
        <button class="btn btn-primary text-nowrap">Tìm kiếm</button>
    </form>

    <p>Tìm thấy <?= count($students) ?> sinh viên</p>
    <table class="table align-middle">
        <thead>
            <tr>
                <th>STT</th>
                <th>Mã SV</th>
                <th>Họ tên</th>
                <th>Giới tính</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $key => $student) { ?>
                <tr>
                    <td><?= $key + 1 ?></td>
                    <td><?= htmlspecialchars($student->studentCode) ?></td>
                    <td><?= htmlspecialchars($student->fullName) ?></td>
                    <td><?= htmlspecialchars($student->gender) ?></td>
                    <td>
                        <a href="test-pdo4.php?action=edit&id=<?= $student->id ?>" class="btn btn-warning btn-sm">Sửa</a>
                        <form method="post" action="test-pdo4.php" class="d-inline"
                              onsubmit="return confirm('Bạn có chắc muốn xóa sinh viên này?')">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $student->id ?>">
                            <button class="btn btn-danger btn-sm">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</main>
</body>
</html>
