<div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 4rem;">
    <div>
        <h1 style="font-size: 1.75rem; font-weight: 700; color: var(--slate-900); letter-spacing: -0.03em;">Đội ngũ nhân sự</h1>
        <p style="color: var(--slate-500); font-size: 0.875rem; margin-top: 0.25rem;">Quản lý hồ sơ nhân viên và quyền truy cập hệ thống.</p>
    </div>
    <a href="/index.php?controller=staff&action=create" class="btn-premium" style="padding: 0.75rem 1.5rem; border-radius: var(--radius-sm);">
        <i class="fas fa-plus" style="font-size: 0.75rem;"></i> 
        <span>Thêm nhân viên</span>
    </a>
</div>

<div class="card">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th style="padding-left: 2rem; width: 30%;">Hồ sơ nhân viên</th>
                    <th>Vai trò chính</th>
                    <th>Thông tin liên lạc</th>
                    <th>Lương cơ bản</th>
                    <th>Ngày gia nhập</th>
                    <th style="text-align: right; padding-right: 2rem;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($staff)): ?>
                <tr>
                    <td colspan="6" style="text-align: center; color: var(--slate-400); padding: 6rem 0; font-size: 0.875rem; font-weight: 500;">
                        Chưa có dữ liệu nhân sự trong hệ thống.
                    </td>
                </tr>
                <?php endif; ?>

                <?php foreach ($staff as $member): ?>
                <tr>
                    <td style="padding-left: 2rem;">
                        <div style="display: flex; align-items: center; gap: 1rem;">
                            <div style="width: 40px; height: 40px; background: var(--slate-100); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 0.875rem; font-weight: 700; color: var(--slate-600);">
                                <?= substr($member->name, 0, 1) ?>
                            </div>
                            <div>
                                <span style="font-weight: 600; color: var(--slate-900); display: block; font-size: 0.9375rem;"><?= $member->name ?></span>
                                <span style="font-size: 0.75rem; color: var(--slate-400); font-weight: 500;">@<?= $member->username ?></span>
                            </div>
                        </div>
                    </td>
                    <td>
                         <span class="badge" style="background: #f1f5f9; color: var(--slate-600);"><?= $member->role ?></span>
                         <div style="color: var(--slate-700); font-size: 0.8125rem; font-weight: 600; margin-top: 0.5rem;"><?= $member->position ?></div>
                    </td>
                    <td>
                        <div style="font-size: 0.875rem; color: var(--slate-600); font-weight: 500; display: flex; align-items: center; gap: 0.5rem;">
                            <i class="fas fa-phone" style="font-size: 0.75rem; opacity: 0.3;"></i>
                            <?= $member->phone ?>
                        </div>
                    </td>
                    <td>
                        <span style="color: var(--slate-900); font-weight: 700; font-size: 0.9375rem;"><?= number_format($member->salary, 0, ',', '.') ?> <small style="font-weight: 500; opacity: 0.5;">đ</small></span>
                    </td>
                    <td>
                         <span style="color: var(--slate-400); font-size: 0.8125rem; font-weight: 500;"><?= date('d/m/Y', strtotime($member->join_date)) ?></span>
                    </td>
                    <td style="text-align: right; padding-right: 2rem;">
                         <div style="display: flex; gap: 1rem; justify-content: flex-end; align-items: center;">
                            <a href="/index.php?controller=staff&action=edit&id=<?= $member->id ?>" style="color: var(--slate-900); text-decoration: none; font-size: 0.8125rem; font-weight: 600; padding: 0.4rem 0.8rem; border-radius: 6px; hover: background: var(--slate-50);">Sửa</a>
                            <a href="/index.php?controller=staff&action=delete&id=<?= $member->id ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa nhân sự này?')" style="color: var(--danger); text-decoration: none; font-size: 0.8125rem; font-weight: 600; padding: 0.4rem 0.8rem; border-radius: 6px; hover: background: #fef2f2;">Xóa</a>
                         </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
