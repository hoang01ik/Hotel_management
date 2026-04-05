<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
    <div class="glass" style="padding: 1.5rem;">
        <h3 style="font-size: 1rem; font-weight: 700; margin-bottom: 1.25rem; color: var(--text-primary);">Cảnh báo tồn kho thấp</h3>
        <div style="display: flex; flex-direction: column; gap: 0.75rem;">
            <?php foreach ($items as $item): ?>
                <?php if ($item->qty <= 50): ?>
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem; background: rgba(239, 68, 68, 0.05); border: 1px solid rgba(239, 68, 68, 0.1); border-radius: 4px;">
                    <span style="font-size: 0.875rem; color: var(--text-primary);"><?= $item->name ?></span>
                    <span class="badge badge-danger" style="font-size: 0.65rem; padding: 0.2rem 0.5rem;"><?= $item->qty ?> <?= $item->unit ?> còn lại</span>
                </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="glass" style="padding: 1.5rem; display: flex; align-items: center; justify-content: center;">
        <button class="btn-premium" onclick="location.href='/index.php?controller=inventory&action=create'" style="background: var(--primary); border: none; border-radius: 4px; padding: 0.75rem 1.5rem;">
            <i class="fas fa-plus"></i> Nhập kho mới
        </button>
    </div>
</div>

<div class="glass" style="padding: 2rem;">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Vật tư / Tài sản</th>
                    <th>Số lượng</th>
                    <th>Đơn vị</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td style="font-weight: 600; color: var(--text-primary);"><?= $item->name ?></td>
                    <td><?= $item->qty ?></td>
                    <td><?= $item->unit ?></td>
                    <td>
                        <?php 
                        $statusBadge = $item->qty <= 50 ? 'badge-danger' : 'badge-success';
                        $statusText = $item->qty <= 50 ? 'Sắp hết' : 'Ổn định';
                        ?>
                        <span class="badge <?= $statusBadge ?>" style="font-size: 0.65rem; padding: 0.2rem 0.6rem;">
                            <?= $statusText ?>
                        </span>
                    </td>
                    <td>
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="/index.php?controller=inventory&action=edit&id=<?= $item->id ?>" class="glass" style="padding: 0.5rem; border: 1px solid var(--border-light); border-radius: 4px; color: var(--primary);"><i class="fas fa-edit"></i></a>
                            <a href="/index.php?controller=inventory&action=delete&id=<?= $item->id ?>" class="glass" onclick="return confirm('Xóa vật tư này?')" style="padding: 0.5rem; border: 1px solid var(--border-light); border-radius: 4px; color: var(--danger);"><i class="fas fa-trash"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
