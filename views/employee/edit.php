<div class="card form-card">
    <h2 class="page-title">Chỉnh sửa nhân viên</h2>
    <p class="page-subtitle">Cập nhật thông tin hồ sơ nhân viên</p>

    <?php if (!empty($errors)): ?>
        <div class="error-box">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($employee): ?>
    <form method="POST" action="index.php?action=update" class="form">
        <input type="hidden" name="id" value="<?= htmlspecialchars($employee['id']) ?>">

        <div class="form-group">
            <label>Mã nhân viên</label>
            <input type="text" name="employee_code" value="<?= htmlspecialchars($employee['employee_code'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Họ tên</label>
            <input type="text" name="full_name" value="<?= htmlspecialchars($employee['full_name'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Ngày sinh</label>
            <input type="date" name="date_of_birth" value="<?= htmlspecialchars($employee['date_of_birth'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Giới tính</label>
            <select name="gender">
                <option value="Nam" <?= (($employee['gender'] ?? '') === 'Nam') ? 'selected' : '' ?>>Nam</option>
                <option value="Nữ" <?= (($employee['gender'] ?? '') === 'Nữ') ? 'selected' : '' ?>>Nữ</option>
            </select>
        </div>

        <div class="form-group">
            <label>Số điện thoại</label>
            <input type="text" name="phone" value="<?= htmlspecialchars($employee['phone'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($employee['email'] ?? '') ?>">
        </div>

        <div class="form-group full">
            <label>Địa chỉ</label>
            <input type="text" name="address" value="<?= htmlspecialchars($employee['address'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Phòng ban</label>
            <select name="department_id">
                <?php foreach ($departments as $department): ?>
                    <option value="<?= $department['department_id'] ?>"
                        <?= ((int)($employee['department_id'] ?? 0) === (int)$department['department_id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($department['department_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Chức vụ</label>
            <select name="position_id">
                <?php foreach ($positions as $position): ?>
                    <option value="<?= $position['position_id'] ?>"
                        <?= ((int)($employee['position_id'] ?? 0) === (int)$position['position_id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($position['position_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Ngày vào làm</label>
            <input type="date" name="hire_date" value="<?= htmlspecialchars($employee['hire_date'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Lương</label>
            <input type="text" name="salary" value="<?= htmlspecialchars($employee['salary'] ?? '') ?>">
        </div>

        <div class="form-group full">
            <label>Trạng thái</label>
            <select name="status">
                <option value="Đang làm việc" <?= (($employee['status'] ?? '') === 'Đang làm việc') ? 'selected' : '' ?>>Đang làm việc</option>
                <option value="Nghỉ việc" <?= (($employee['status'] ?? '') === 'Nghỉ việc') ? 'selected' : '' ?>>Nghỉ việc</option>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit">Cập nhật</button>
            <a href="index.php?action=list" class="btn btn-secondary">Quay lại</a>
        </div>
    </form>
    <?php else: ?>
        <p>Không tìm thấy nhân viên.</p>
    <?php endif; ?>
</div>