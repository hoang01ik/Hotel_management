<div class="glass" style="max-width: 600px; margin: 0 auto; padding: 2.5rem; border-radius: 8px; border: 1px solid var(--border-light);">
    <form action="/index.php?controller=expense&action=update" method="POST">
        <input type="hidden" name="id" value="<?= $expense->id ?>">
        <div style="display: flex; flex-direction: column; gap: 1.5rem;">
            <div>
                <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; color: #94a3b8;">Ngày lập phiếu</label>
                <input type="date" name="expense_date" value="<?= $expense->date ?>" required class="glass" style="width: 100%; padding: 0.75rem; background: #0f172a; border: 1px solid var(--border-light); border-radius: 4px; color: #fff;">
            </div>

            <div>
                <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; color: #94a3b8;">Hạng mục chi phí</label>
                <select name="category" required class="glass" style="width: 100%; padding: 0.75rem; background: #0f172a; border: 1px solid var(--border-light); border-radius: 4px; color: #fff;">
                    <?php 
                    $cats = ['Tiền Điện', 'Tiền Nước', 'Lương Nhân Viên', 'Vật tư & Hóa phẩm', 'Bảo trì & Sửa chữa', 'Marketing', 'Khác'];
                    foreach($cats as $cat): ?>
                    <option value="<?= $cat ?>" <?= $expense->category == $cat ? 'selected' : '' ?>><?= $cat ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; color: #94a3b8;">Số tiền chi (₫)</label>
                <input type="number" name="amount" value="<?= (int)$expense->amount ?>" required class="glass" style="width: 100%; padding: 0.75rem; background: #0f172a; border: 1px solid var(--border-light); border-radius: 4px; color: #fff;">
            </div>

            <div>
                <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; color: #94a3b8;">Nội dung chi tiết</label>
                <textarea name="description" rows="3" class="glass" style="width: 100%; padding: 0.75rem; background: #0f172a; border: 1px solid var(--border-light); border-radius: 4px; color: #fff;"><?= $expense->description ?></textarea>
            </div>

            <div>
                <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; color: #94a3b8;">Trạng thái thanh toán</label>
                <div style="display: flex; gap: 2rem;">
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                        <input type="radio" name="status" value="Paid" <?= $expense->status == 'Paid' ? 'checked' : '' ?> style="accent-color: var(--success);">
                        <span>Đã thanh toán</span>
                    </label>
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                        <input type="radio" name="status" value="Pending" <?= $expense->status == 'Pending' ? 'checked' : '' ?> style="accent-color: var(--warning);">
                        <span>Đang chờ xử lý</span>
                    </label>
                </div>
            </div>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2.5rem; justify-content: flex-end;">
            <button type="button" onclick="history.back()" class="glass" style="padding: 0.6rem 1.5rem; border-radius: 4px; cursor: pointer; color: #94a3b8; border: 1px solid var(--border-light); background: transparent;">HỦY</button>
            <button type="submit" class="btn-premium" style="padding: 0.6rem 2.5rem; background: var(--primary); border: none; border-radius: 4px; color: #fff;">CẬP NHẬT PHIẾU CHI</button>
        </div>
    </form>
</div>
