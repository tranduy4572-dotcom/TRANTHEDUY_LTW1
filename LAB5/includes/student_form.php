<?php /* Form dùng chung cho add.php và edit.php. Cần sẵn: $title, $message, $student */ ?>
<div class="container mt-4">
    <h2><?= $title ?></h2>
    <?php if ($message !== ""): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <label for="studentCode" class="form-label">Mã sinh viên</label>
            <input id="studentCode" type="text" name="studentCode" class="form-control" maxlength="20" required
                   value="<?= htmlspecialchars($student->studentCode) ?>">
        </div>
        <div class="mb-3">
            <label for="fullname" class="form-label">Họ và tên</label>
            <input id="fullname" type="text" name="fullname" class="form-control" maxlength="100" required
                   value="<?= htmlspecialchars($student->fullName) ?>">
        </div>
        <div class="mb-3">
            <label for="phone" class="form-label">Số điện thoại</label>
            <input id="phone" type="text" name="phone" class="form-control" maxlength="20"
                   value="<?= htmlspecialchars($student->phone ?? "") ?>">
        </div>
        <div class="mb-3">
            <label class="form-label d-block">Giới tính</label>
            <?php $isFemale = mb_strtolower($student->gender) === "nữ"; ?>
            <div class="form-check">
                <input id="genderMale" class="form-check-input" type="radio" name="gender" value="Nam" <?= $isFemale ? "" : "checked" ?>>
                <label for="genderMale" class="form-check-label">Nam</label>
            </div>
            <div class="form-check">
                <input id="genderFemale" class="form-check-input" type="radio" name="gender" value="Nữ" <?= $isFemale ? "checked" : "" ?>>
                <label for="genderFemale" class="form-check-label">Nữ</label>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Lưu</button>
        <a href="index.php" class="btn btn-secondary">Quay lại</a>
    </form>
</div>
