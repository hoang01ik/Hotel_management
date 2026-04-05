<div class="card" style="max-width: 640px; margin: 2rem auto; padding: 3rem; box-shadow: var(--shadow-md);">
    <div style="margin-bottom: 2.5rem; text-align: center;">
        <h2 style="font-size: 1.5rem; font-weight: 700; color: var(--slate-900);">Chỉnh sửa phiếu thu/chi</h2>
        <p style="color: var(--slate-500); font-size: 0.8125rem; margin-top: 0.5rem; font-weight: 500;">Cập nhật thông tin chi tiết cho bản ghi tài chính ID: #<?= $expense->id ?></p>
    </div>

    <form action="/index.php?controller=expense&action=update" method="POST">
        <input type="hidden" name="id" value="<?= $expense->id ?>">
        <div style="display: flex; flex-direction: column; gap: 1.75rem;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div>
                    <label style="display: block; font-size: 0.8125rem; font-weight: 700; margin-bottom: 0.5rem; color: var(--slate-900);">Ngày lập phiếu</label>
                    <input type="date" name="expense_date" value="<?= $expense->date ?>" required style="width: 100%; padding: 0.75rem 1rem; border: var(--border-main); border-radius: 10px; font-size: 0.875rem; font-weight: 500; color: var(--slate-900);">
                </div>

                <div>
                    <label style="display: block; font-size: 0.8125rem; font-weight: 700; margin-bottom: 0.5rem; color: var(--slate-900);">Loại phiếu</label>
                    <select name="type" required style="width: 100%; padding: 0.75rem 1rem; border: var(--border-main); border-radius: 10px; font-size: 0.875rem; font-weight: 500; color: var(--slate-900);">
                        <option value="Expense" <?= $expense->type == 'Expense' ? 'selected' : '' ?>>Phiếu Chi (Tiền ra)</option>
                        <option value="Income" <?= $expense->type == 'Income' ? 'selected' : '' ?>>Phiếu Thu (Tiền vào)</option>
                    </select>
                </div>
            </div>

            <div>
                <label style="display: block; font-size: 0.8125rem; font-weight: 700; margin-bottom: 0.5rem; color: var(--slate-900);">Hạng mục dịch vụ/chi phí</label>
                <select name="category" required style="width: 100%; padding: 0.75rem 1rem; border: var(--border-main); border-radius: 10px; font-size: 0.875rem; font-weight: 500; color: var(--slate-900);">
                    <?php 
                    $cats = ['Thanh toán phòng', 'Số hóa điện/nước', 'Lương Nhân Viên', 'Vật tư & Hóa phẩm', 'Bảo trì & Sửa chữa', 'Marketing', 'Khác'];
                    foreach($cats as $cat): ?>
                    <option value="<?= $cat ?>" <?= $expense->category == $cat ? 'selected' : '' ?>><?= $cat ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label style="display: block; font-size: 0.8125rem; font-weight: 700; margin-bottom: 0.5rem; color: var(--slate-900);">Số tiền thực hiện (₫)</label>
                <input type="number" name="amount" value="<?= (int)$expense->amount ?>" required style="width: 100%; padding: 0.75rem 1rem; border: var(--border-main); border-radius: 10px; font-size: 1.125rem; font-weight: 700; color: var(--slate-900);">
            </div>

            <div>
                <label style="display: block; font-size: 0.8125rem; font-weight: 700; margin-bottom: 0.5rem; color: var(--slate-900);">Nội dung chi tiết</label>
                <textarea name="description" rows="3" style="width: 100%; padding: 1rem; border: var(--border-main); border-radius: 10px; font-size: 0.875rem; font-weight: 500; color: var(--slate-900); font-family: inherit; resize: none;"><?= $expense->description ?></textarea>
            </div>

            <div>
                <label style="display: block; font-size: 0.8125rem; font-weight: 700; margin-bottom: 1rem; color: var(--slate-900);">Trạng thái thanh toán</label>
                <div style="display: flex; gap: 3rem;">
                    <label style="display: flex; align-items: center; gap: 0.75rem; cursor: pointer; font-size: 0.875rem; font-weight: 600; color: var(--slate-700);">
                        <input type="radio" name="status" value="Paid" <?= $expense->status == 'Paid' ? 'checked' : '' ?> style="accent-color: #10b981; width: 18px; height: 18px;">
                        <span>Đã thanh toán</span>
                    </label>
                    <label style="display: flex; align-items: center; gap: 0.75rem; cursor: pointer; font-size: 0.875rem; font-weight: 600; color: var(--slate-700);">
                        <input type="radio" name="status" value="Pending" <?= $expense->status == 'Pending' ? 'checked' : '' ?> style="accent-color: #f59e0b; width: 18px; height: 18px;">
                        <span>Đang chờ xử lý</span>
                    </label>
                </div>
            </div>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 3.5rem;">
            <button type="button" onclick="history.back()" style="flex: 1; padding: 0.875rem; border-radius: 12px; cursor: pointer; color: var(--slate-400); border: var(--border-main); background: transparent; font-size: 0.875rem; font-weight: 700; transition: 0.2s;">Hủy bỏ</button>
            <button type="submit" class="btn-premium" style="flex: 2; padding: 0.875rem; border-radius: 12px; font-size: 0.875rem; font-weight: 700; justify-content: center;">Cập nhật bản ghi</button>
        </div>
    </form>
</div>
