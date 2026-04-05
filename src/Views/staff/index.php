<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h2 style="font-size: 1.25rem; font-weight: 600;">Danh sách nhân sự</h2>
    <button class="btn-premium" onclick="location.href='/index.php?controller=staff&action=create'" style="padding: 0.75rem 1.5rem; background: var(--primary); color: var(--text-primary); border: none; border-radius: 4px; font-weight: 600; cursor: pointer;">
        <i class="fas fa-plus"></i> Thêm nhân viên
    </button>
</div>

<div class="glass" style="padding: 2rem;">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Nhân viên</th>
                    <th>Chức vụ</th>
                    <th>Số điện thoại</th>
                    <th>Mức lương</th>
                    <th>Ngày vào làm</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($staff)): ?>
                <tr>
                    <td colspan="6" style="text-align: center; color: var(--text-muted); padding: 3rem;">
                        Chưa có dữ liệu nhân viên.
                    </td>
                </tr>
                <?php endif; ?>

                <?php foreach ($staff as $member): ?>
                <tr>
                    <td style="display: flex; align-items: center; gap: 0.75rem;">
                        <div style="width: 32px; height: 32px; border-radius: 4px; background: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: bold; color: var(--text-primary);">
                            <?= substr($member->name, 0, 1) ?>
                        </div>
                        <span style="color: var(--text-primary); font-weight: 500;"><?= $member->name ?></span>
                    </td>
                    <td><span class="badge" style="background: rgba(99, 102, 241, 0.1); color: var(--primary); font-size: 0.65rem; padding: 0.2rem 0.6rem;"><?= $member->position ?></span></td>
                    <td><?= $member->phone ?></td>
                    <td style="color: var(--text-primary); font-weight: 600;"><?= $member->salary ?></td>
                    <td><?= $member->join_date ?></td>
                    <td>
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="/index.php?controller=staff&action=edit&id=<?= $member->id ?>" class="glass" style="padding: 0.5rem; border: 1px solid var(--border-light); border-radius: 4px; color: var(--primary);"><i class="fas fa-edit"></i></a>
                            <a href="/index.php?controller=staff&action=delete&id=<?= $member->id ?>" class="glass" onclick="return confirm('Xóa nhân viên này?')" style="padding: 0.5rem; border: 1px solid var(--border-light); border-radius: 4px; color: var(--danger);"><i class="fas fa-trash"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
