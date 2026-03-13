<div class="card form-card">
    <h2 class="page-title">Thêm nhân viên</h2>
    <p class="page-subtitle">Nhập thông tin hồ sơ nhân viên mới vào hệ thống</p>

    <?php if (!empty($errors)): ?>
        <div class="error-box">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="index.php?action=store" class="form">
        <div class="form-group">
            <label>Mã nhân viên</label>
            <input type="text" name="employee_code" value="<?= htmlspecialchars($_POST['employee_code'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Họ tên</label>
            <input type="text" name="full_name" value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Ngày sinh</label>
            <input type="date" name="date_of_birth" value="<?= htmlspecialchars($_POST['date_of_birth'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Giới tính</label>
            <select name="gender">
                <option value="">-- Chọn giới tính --</option>
                <option value="Nam">Nam</option>
                <option value="Nữ">Nữ</option>
            </select>
        </div>

        <div class="form-group">
            <label>Số điện thoại</label>
            <input type="text" name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        </div>

        <div class="form-group full">
            <label>Địa chỉ</label>
            <input type="text" name="address" value="<?= htmlspecialchars($_POST['address'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Phòng ban</label>
            <select name="department_id">
                <option value="">-- Chọn phòng ban --</option>
                <?php foreach ($departments as $department): ?>
                    <option value="<?= $department['department_id'] ?>">
                        <?= htmlspecialchars($department['department_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Chức vụ</label>
            <select name="position_id">
                <option value="">-- Chọn chức vụ --</option>
                <?php foreach ($positions as $position): ?>
                    <option value="<?= $position['position_id'] ?>">
                        <?= htmlspecialchars($position['position_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Ngày vào làm</label>
            <input type="date" name="hire_date" value="<?= htmlspecialchars($_POST['hire_date'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Lương</label>
            <input type="text" name="salary" value="<?= htmlspecialchars($_POST['salary'] ?? '') ?>">
        </div>

        <div class="form-group full">
            <label>Trạng thái</label>
            <select name="status">
                <option value="">-- Chọn trạng thái --</option>
                <option value="Đang làm việc">Đang làm việc</option>
                <option value="Nghỉ việc">Nghỉ việc</option>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit">Lưu nhân viên</button>
            <a href="index.php?action=list" class="btn btn-secondary">Quay lại</a>
        </div>
    </form>
</div>