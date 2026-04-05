<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h2 style="font-size: 1.25rem; font-weight: 600;">Danh sách nhân sự</h2>
    <button class="glass" style="padding: 0.75rem 1.5rem; background: var(--primary); color: #fff; border: none; border-radius: 0.75rem; font-weight: 600; cursor: pointer;">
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
                        <div style="width: 32px; height: 32px; border-radius: 50%; background: #1e293b; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: bold; color: var(--text-muted);">
                            <?= substr($member->name, 0, 1) ?>
                        </div>
                        <span><?= $member->name ?></span>
                    </td>
                    <td><span class="badge" style="background: rgba(99, 102, 241, 0.1); color: var(--primary);"><?= $member->position ?></span></td>
                    <td><?= $member->phone ?></td>
                    <td style="color: var(--accent); font-weight: 600;"><?= $member->salary ?></td>
                    <td><?= $member->join_date ?></td>
                    <td>
                        <div style="display: flex; gap: 0.5rem;">
                            <button class="glass" style="padding: 0.5rem; border: none; cursor: pointer; color: var(--text-muted);"><i class="fas fa-edit"></i></button>
                            <button class="glass" style="padding: 0.5rem; border: none; cursor: pointer; color: var(--danger);"><i class="fas fa-trash"></i></button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
