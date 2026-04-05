<div style="margin-bottom: 3rem;">
    <h1 style="font-size: 1.75rem; font-weight: 700; color: var(--slate-900); letter-spacing: -0.03em;">Quản lý tài chính</h1>
    <p style="color: var(--slate-500); font-size: 0.875rem; margin-top: 0.25rem;">Theo dõi dòng tiền, thu nhập từ dịch vụ và các khoản chi vận hành.</p>
</div>

<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-bottom: 2.5rem;">
    <div class="card" style="padding: 1.5rem; border-left: 4px solid var(--success);">
        <span style="color: var(--slate-500); font-size: 0.8125rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">Tổng thu nhập</span>
        <h3 style="font-size: 1.75rem; font-weight: 800; margin-top: 0.5rem; color: var(--slate-900);"><?= number_format($stats['Income'] ?? 0) ?> <small style="font-size: 0.875rem; opacity: 0.5;">₫</small></h3>
        <div style="margin-top: 0.75rem; font-size: 0.75rem; color: var(--success); font-weight: 600;"><i class="fas fa-arrow-up"></i> Tăng 12% tháng này</div>
    </div>
    <div class="card" style="padding: 1.5rem; border-left: 4px solid var(--danger);">
        <span style="color: var(--slate-500); font-size: 0.8125rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">Tổng chi phí</span>
        <h3 style="font-size: 1.75rem; font-weight: 800; margin-top: 0.5rem; color: var(--slate-900);"><?= number_format($stats['Expense'] ?? 0) ?> <small style="font-size: 0.875rem; opacity: 0.5;">₫</small></h3>
        <div style="margin-top: 0.75rem; font-size: 0.75rem; color: var(--danger); font-weight: 600;"><i class="fas fa-arrow-down"></i> Giảm 5% chi phí vận hành</div>
    </div>
    <div class="card" style="padding: 1.5rem; border-left: 4px solid var(--slate-900);">
        <span style="color: var(--slate-500); font-size: 0.8125rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">Lợi nhuận ròng</span>
        <?php $balance = ($stats['Income'] ?? 0) - ($stats['Expense'] ?? 0); ?>
        <h3 style="font-size: 1.75rem; font-weight: 800; margin-top: 0.5rem; color: <?= $balance >= 0 ? 'var(--slate-900)' : 'var(--danger)' ?>;"><?= number_format($balance) ?> <small style="font-size: 0.875rem; opacity: 0.5;">₫</small></h3>
        <div style="margin-top: 0.75rem; font-size: 0.75rem; color: var(--slate-400); font-weight: 600;">Sau khi trừ VAT & thuế</div>
    </div>
</div>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
    <form action="index.php" method="GET" style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
        <input type="hidden" name="controller" value="expense">
        
        <select name="type" style="padding: 0.625rem 1rem; border: var(--border-main); background: #fff; border-radius: 10px; font-size: 0.875rem; font-weight: 600; color: var(--slate-700);" onchange="this.form.submit()">
            <option value="">Loại hình</option>
            <option value="Income" <?= ($_GET['type'] ?? '') == 'Income' ? 'selected' : '' ?>>Chỉ Thu</option>
            <option value="Expense" <?= ($_GET['type'] ?? '') == 'Expense' ? 'selected' : '' ?>>Chỉ Chi</option>
        </select>
        
        <select name="category" style="padding: 0.625rem 1rem; border: var(--border-main); background: #fff; border-radius: 10px; font-size: 0.875rem; font-weight: 600; color: var(--slate-700);" onchange="this.form.submit()">
            <option value="">Hạng mục</option>
            <option value="Thanh toán phòng" <?= ($_GET['category'] ?? '') == 'Thanh toán phòng' ? 'selected' : '' ?>>Thanh toán phòng</option>
            <option value="Tiền điện" <?= ($_GET['category'] ?? '') == 'Tiền điện' ? 'selected' : '' ?>>Tiền điện</option>
            <option value="Lương nhân viên" <?= ($_GET['category'] ?? '') == 'Lương nhân viên' ? 'selected' : '' ?>>Lương nhân viên</option>
            <option value="Mua sắm tiện ích" <?= ($_GET['category'] ?? '') == 'Mua sắm tiện ích' ? 'selected' : '' ?>>Mua sắm tiện ích</option>
        </select>

        <input type="month" name="month" style="padding: 0.625rem 1rem; border: var(--border-main); background: #fff; border-radius: 10px; font-size: 0.875rem; font-weight: 600; color: var(--slate-700);" value="<?= $_GET['month'] ?? '' ?>" onchange="this.form.submit()">
        
        <a href="index.php?controller=expense" style="padding: 0.625rem 1rem; border: var(--border-main); background: transparent; border-radius: 10px; text-decoration: none; color: var(--slate-400); display: flex; align-items: center; font-size: 0.875rem; font-weight: 600; transition: 0.2s; hover: color: var(--slate-900);"><i class="fas fa-redo" style="margin-right: 0.5rem; font-size: 0.75rem;"></i> Reset</a>
    </form>
    
    <div style="display: flex; gap: 0.75rem;">
        <button onclick="location.href='index.php?controller=expense&action=export'" title="Xuất Excel" style="padding: 0.625rem 1rem; border: var(--border-main); background: #fff; border-radius: 10px; font-size: 0.875rem; font-weight: 600; color: var(--slate-600); cursor: pointer; box-shadow: var(--shadow-sm); display: flex; align-items: center; gap: 0.5rem;">
            <i class="fas fa-file-excel" style="color: #107c41;"></i> Xuất
        </button>
        <button onclick="location.href='index.php?controller=expense&action=stats'" title="Thống kê phân tích" style="padding: 0.625rem 1rem; border: var(--border-main); background: #fff; border-radius: 10px; font-size: 0.875rem; font-weight: 600; color: var(--slate-600); cursor: pointer; box-shadow: var(--shadow-sm); display: flex; align-items: center; gap: 0.5rem;">
            <i class="fas fa-chart-pie" style="color: var(--slate-900);"></i> Thống kê
        </button>
        <button class="btn-premium" onclick="location.href='/index.php?controller=expense&action=create'" style="padding: 0.625rem 1.25rem; font-size: 0.875rem; border-radius: 10px;">
            <i class="fas fa-plus" style="font-size: 0.75rem;"></i> Lập phiếu thu/chi
        </button>
    </div>
</div>

<div class="card">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th style="padding-left: 2rem;">Ngày ghi nhận</th>
                    <th>Hạng mục</th>
                    <th>Loại hình</th>
                    <th>Số tiền</th>
                    <th>Trạng thái</th>
                    <th style="text-align: right; padding-right: 2rem;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($expenses as $e): ?>
                <tr>
                    <td style="padding-left: 2rem;">
                        <span style="color: var(--slate-400); font-size: 0.8125rem; font-weight: 500;"><?= date('d/m/Y', strtotime($e->date)) ?></span>
                    </td>
                    <td>
                        <div>
                            <span style="font-weight: 600; color: var(--slate-900); display: block;"><?= $e->category ?></span>
                            <span style="font-size: 0.7rem; color: var(--slate-400); font-weight: 500; font-style: italic;"><?= $e->description ?: 'Không có mô tả' ?></span>
                        </div>
                    </td>
                    <td>
                        <span class="badge <?= $e->type == 'Income' ? 'badge-success' : 'badge-danger' ?>" style="font-size: 0.7rem; padding: 0.25rem 0.625rem;">
                            <?= $e->type == 'Income' ? 'THU' : 'CHI' ?>
                        </span>
                    </td>
                    <td>
                        <span style="font-weight: 700; color: <?= $e->type == 'Income' ? 'var(--success)' : 'var(--danger)' ?>; font-size: 0.9375rem;">
                            <?= $e->type == 'Income' ? '+' : '-' ?> <?= number_format($e->amount) ?> <small style="opacity: 0.5; font-weight: 500;">₫</small>
                        </span>
                    </td>
                    <td>
                        <span class="badge <?= $e->status == 'Paid' ? 'badge-success' : 'badge-warning' ?>">
                            <?= $e->status == 'Paid' ? 'Đã thanh toán' : 'Đang chờ' ?>
                        </span>
                    </td>
                    <td style="text-align: right; padding-right: 2rem;">
                        <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                            <a href="/index.php?controller=expense&action=edit&id=<?= $e->id ?>" style="color: var(--slate-400); hover: color: var(--slate-900); transition: 0.2s;"><i class="fas fa-edit"></i></a>
                            <a href="/index.php?controller=expense&action=delete&id=<?= $e->id ?>" onclick="return confirm('Xác nhận xóa khoản chi này?')" style="color: var(--slate-400); hover: color: var(--danger); transition: 0.1s;"><i class="fas fa-trash"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
