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

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
    <form action="index.php" method="GET" style="display: flex; gap: 1rem; flex-wrap: wrap;">
        <input type="hidden" name="controller" value="expense">
        
        <select name="type" class="glass" style="padding: 0.5rem; border-radius: 0.5rem;" onchange="this.form.submit()">
            <option value="">Tất cả loại hình</option>
            <option value="Income" <?= ($_GET['type'] ?? '') == 'Income' ? 'selected' : '' ?>>Chỉ Thu (Income)</option>
            <option value="Expense" <?= ($_GET['type'] ?? '') == 'Expense' ? 'selected' : '' ?>>Chỉ Chi (Expense)</option>
        </select>
        
        <select name="category" class="glass" style="padding: 0.5rem; border-radius: 0.5rem;" onchange="this.form.submit()">
            <option value="">Hạng mục (Tất cả)</option>
            <option value="Thanh toán phòng" <?= ($_GET['category'] ?? '') == 'Thanh toán phòng' ? 'selected' : '' ?>>Thanh toán phòng</option>
            <option value="Tiền điện" <?= ($_GET['category'] ?? '') == 'Tiền điện' ? 'selected' : '' ?>>Tiền điện</option>
            <option value="Lương nhân viên" <?= ($_GET['category'] ?? '') == 'Lương nhân viên' ? 'selected' : '' ?>>Lương nhân viên</option>
            <option value="Mua sắm tiện ích" <?= ($_GET['category'] ?? '') == 'Mua sắm tiện ích' ? 'selected' : '' ?>>Mua sắm tiện ích</option>
        </select>

        <input type="month" name="month" class="glass" style="padding: 0.5rem; border-radius: 0.5rem;" value="<?= $_GET['month'] ?? '' ?>" onchange="this.form.submit()">
        
        <a href="index.php?controller=expense" class="glass" style="padding: 0.5rem 1rem; border-radius: 0.5rem; text-decoration: none; color: var(--text-muted); display: flex; align-items: center;"><i class="fas fa-redo" style="margin-right: 0.4rem;"></i> Reset</a>
    </form>
    
    <div style="display: flex; gap: 0.75rem;">
        <button class="glass" onclick="location.href='index.php?controller=expense&action=export'" title="Xuất Excel" style="padding: 0.6rem 1.25rem;">
            <i class="fas fa-file-excel" style="color: #107c41; margin-right: 0.5rem;"></i> Xuất Excel
        </button>
        <button class="glass" onclick="location.href='index.php?controller=expense&action=stats'" title="Thống kê phân tích" style="padding: 0.6rem 1.25rem;">
            <i class="fas fa-chart-pie" style="color: var(--primary); margin-right: 0.5rem;"></i> Thống kê
        </button>
        <button class="btn-premium" onclick="location.href='/index.php?controller=expense&action=create'">
            <i class="fas fa-plus"></i> Lập phiếu thu/chi
        </button>
    </div>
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
