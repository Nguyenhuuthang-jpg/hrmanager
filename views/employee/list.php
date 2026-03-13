<div class="card">
    <h2 class="page-title">Danh sách nhân viên</h2>
    <p class="page-subtitle">Quản lý, tìm kiếm và theo dõi hồ sơ nhân viên trong hệ thống</p>

    <div class="toolbar">
        <form method="GET" action="index.php" class="search-form">
            <input type="hidden" name="action" value="list">
            <input
                type="text"
                name="keyword"
                placeholder="Tìm theo mã, tên, số điện thoại, email"
                value="<?= htmlspecialchars($_GET['keyword'] ?? '') ?>"
            >
            <button type="submit">Tìm kiếm</button>
        </form>

        <a href="index.php?action=create" class="btn btn-primary">Thêm nhân viên</a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Mã NV</th>
                    <th>Họ tên</th>
                    <th>Phòng ban</th>
                    <th>Chức vụ</th>
                    <th>SĐT</th>
                    <th>Email</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($employees)): ?>
                    <?php foreach ($employees as $employee): ?>
                        <tr>
                            <td><?= htmlspecialchars($employee['employee_code']) ?></td>
                            <td><?= htmlspecialchars($employee['full_name']) ?></td>
                            <td><?= htmlspecialchars($employee['department_name'] ?? '') ?></td>
                            <td><?= htmlspecialchars($employee['position_name'] ?? '') ?></td>
                            <td><?= htmlspecialchars($employee['phone']) ?></td>
                            <td><?= htmlspecialchars($employee['email']) ?></td>
                            <td>
                                <?php
                                    $statusClass = ($employee['status'] === 'Đang làm việc') ? 'status-working' : 'status-off';
                                ?>
                                <span class="status <?= $statusClass ?>">
                                    <?= htmlspecialchars($employee['status']) ?>
                                </span>
                            </td>
                            <td>
                                <div class="action-links">
                                    <a href="index.php?action=show&id=<?= $employee['id'] ?>" class="btn btn-secondary">Xem</a>
                                    <a href="index.php?action=edit&id=<?= $employee['id'] ?>" class="btn btn-warning">Sửa</a>
                                    <a href="index.php?action=delete&id=<?= $employee['id'] ?>" class="btn btn-danger delete-link">Xoá</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">Không có dữ liệu nhân viên.</div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>