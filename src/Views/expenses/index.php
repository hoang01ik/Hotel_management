<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-bottom: 2rem;">
    <div class="glass" style="padding: 1.5rem; border-top: 4px solid var(--success);">
        <span style="color: var(--text-muted); font-size: 0.8rem; text-transform: uppercase;">Tổng Thu (Incomes)</span>
        <h3 style="font-size: 1.75rem; margin-top: 0.5rem; color: var(--success);"><?= number_format($stats['Income'] ?? 0) ?> ₫</h3>
    </div>
    <div class="glass" style="padding: 1.5rem; border-top: 4px solid var(--danger);">
        <span style="color: var(--text-muted); font-size: 0.8rem; text-transform: uppercase;">Tổng Chi (Expenses)</span>
        <h3 style="font-size: 1.75rem; margin-top: 0.5rem; color: var(--danger);"><?= number_format($stats['Expense'] ?? 0) ?> ₫</h3>
    </div>
    <div class="glass" style="padding: 1.5rem; border-top: 4px solid var(--primary);">
        <span style="color: var(--text-muted); font-size: 0.8rem; text-transform: uppercase;">Lợi nhuận ròng</span>
        <?php $balance = ($stats['Income'] ?? 0) - ($stats['Expense'] ?? 0); ?>
        <h3 style="font-size: 1.75rem; margin-top: 0.5rem; color: <?= $balance >= 0 ? 'var(--success)' : 'var(--danger)' ?>;"><?= number_format($balance) ?> ₫</h3>
    </div>
</div>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
    <h2 style="font-size: 1.25rem;">Lịch sử chi tiêu</h2>
    <button class="btn-premium" onclick="location.href='/index.php?controller=expense&action=create'">
        <i class="fas fa-plus"></i> Lập phiếu chi
    </button>
</div>

<div class="glass" style="padding: 1rem;">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Ngày chi</th>
                    <th>Hạng mục</th>
                    <th>Loại</th>
                    <th>Số tiền</th>
                    <th>Ghi chú</th>
                    <th>Trạng thái</th>
                    <th style="text-align: right;">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($expenses as $e): ?>
                <tr>
                    <td><?= $e->date ?></td>
                    <td style="font-weight: 600; color: var(--text-primary);"><?= $e->category ?></td>
                    <td>
                        <span class="badge <?= $e->type == 'Income' ? 'badge-success' : 'badge-danger' ?>" style="font-size: 0.6rem;">
                            <?= $e->type == 'Income' ? 'THU' : 'CHI' ?>
                        </span>
                    </td>
                    <td style="font-weight: 700; color: <?= $e->type == 'Income' ? 'var(--success)' : 'var(--danger)' ?>;">
                        <?= $e->type == 'Income' ? '+' : '-' ?> <?= number_format($e->amount) ?> ₫
                    </td>
                    <td style="color: var(--text-muted); font-style: italic;"><?= $e->description ?></td>
                    <td>
                        <span class="badge <?= $e->status == 'Paid' ? 'badge-success' : 'badge-warning' ?>">
                            <?= $e->status == 'Paid' ? 'Đã chi' : 'Đang chờ' ?>
                        </span>
                    </td>
                    <td style="text-align: right;">
                        <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                            <button onclick="location.href='/index.php?controller=expense&action=edit&id=<?= $e->id ?>'" class="glass" style="padding: 0.4rem;"><i class="fas fa-edit"></i></button>
                            <button onclick="if(confirm('Xác nhận xóa khoản chi này?')) location.href='/index.php?controller=expense&action=delete&id=<?= $e->id ?>'" class="glass" style="padding: 0.4rem; color: var(--danger);"><i class="fas fa-trash"></i></button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
