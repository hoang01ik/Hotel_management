<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <p style="color: var(--text-muted); font-size: 0.9rem;">Danh sách các tiện ích có thể gán cho phòng.</p>
    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
    <button class="btn-premium" onclick="location.href='/index.php?controller=utility&action=create'" style="background: var(--primary); border: none; border-radius: 4px; padding: 0.6rem 1.25rem;">
        <i class="fas fa-plus"></i> Thêm tiện ích mới
    </button>
    <?php endif; ?>
</div>

<div class="glass" style="padding: 1rem;">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th style="width: 80px;">ID</th>
                    <th>Biểu tượng</th>
                    <th>Tên tiện ích</th>
                    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                    <th style="width: 150px; text-align: right;">Hành động</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($utilities as $u): ?>
                <tr>
                    <td>#<?= $u->id ?></td>
                    <td>
                        <div style="width: 40px; height: 40px; border-radius: 8px; background: rgba(99, 102, 241, 0.1); border: 1px solid var(--border-light); display: flex; align-items: center; justify-content: center; color: var(--primary);">
                            <i class="fas <?= $u->icon ?>"></i>
                        </div>
                    </td>
                    <td style="font-weight: 600;"><?= $u->name ?></td>
                    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                    <td style="text-align: right;">
                        <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                            <button onclick="location.href='/index.php?controller=utility&action=edit&id=<?= $u->id ?>'" class="glass" style="padding: 0.4rem; border: 1px solid var(--border-light); border-radius: 4px; color: var(--primary); cursor: pointer; background: transparent;"><i class="fas fa-edit"></i></button>
                            <button onclick="if(confirm('Xác nhận xóa tiện ích này?')) location.href='/index.php?controller=utility&action=delete&id=<?= $u->id ?>'" class="glass" style="padding: 0.4rem; border: 1px solid var(--border-light); border-radius: 4px; color: var(--danger); cursor: pointer; background: transparent;"><i class="fas fa-trash"></i></button>
                        </div>
                    </td>
                    <?php endif; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
