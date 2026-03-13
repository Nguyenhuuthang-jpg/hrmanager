<div class="card">
    <h2 class="page-title">Chi tiết nhân viên</h2>
    <p class="page-subtitle">Thông tin đầy đủ của hồ sơ nhân viên</p>

    <?php if ($employee): ?>
        <div class="detail-grid">
            <div class="detail-item">
                <strong>Mã nhân viên</strong>
                <?= htmlspecialchars($employee['employee_code']) ?>
            </div>
            <div class="detail-item">
                <strong>Họ tên</strong>
                <?= htmlspecialchars($employee['full_name']) ?>
            </div>
            <div class="detail-item">
                <strong>Ngày sinh</strong>
                <?= htmlspecialchars($employee['date_of_birth']) ?>
            </div>
            <div class="detail-item">
                <strong>Giới tính</strong>
                <?= htmlspecialchars($employee['gender']) ?>
            </div>
            <div class="detail-item">
                <strong>Số điện thoại</strong>
                <?= htmlspecialchars($employee['phone']) ?>
            </div>
            <div class="detail-item">
                <strong>Email</strong>
                <?= htmlspecialchars($employee['email']) ?>
            </div>
            <div class="detail-item">
                <strong>Địa chỉ</strong>
                <?= htmlspecialchars($employee['address']) ?>
            </div>
            <div class="detail-item">
                <strong>Phòng ban</strong>
                <?= htmlspecialchars($employee['department_name'] ?? '') ?>
            </div>
            <div class="detail-item">
                <strong>Chức vụ</strong>
                <?= htmlspecialchars($employee['position_name'] ?? '') ?>
            </div>
            <div class="detail-item">
                <strong>Ngày vào làm</strong>
                <?= htmlspecialchars($employee['hire_date']) ?>
            </div>
            <div class="detail-item">
                <strong>Lương</strong>
                <?= htmlspecialchars($employee['salary']) ?>
            </div>
            <div class="detail-item">
                <strong>Trạng thái</strong>
                <?= htmlspecialchars($employee['status']) ?>
            </div>
        </div>

        <div class="form-actions detail-actions">
            <a href="index.php?action=edit&id=<?= $employee['id'] ?>" class="btn btn-warning">Sửa</a>
            <a href="index.php?action=list" class="btn btn-secondary">Quay lại</a>
        </div>
    <?php else: ?>
        <p>Không tìm thấy nhân viên.</p>
    <?php endif; ?>
</div>