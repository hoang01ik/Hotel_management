<div class="card" style="max-width: 640px; margin: 2rem auto; padding: 3rem; box-shadow: var(--shadow-md);">
    <div style="margin-bottom: 2.5rem; text-align: center;">
        <h2 style="font-size: 1.5rem; font-weight: 700; color: var(--slate-900);">Lập phiếu thu/chi mới</h2>
        <p style="color: var(--slate-500); font-size: 0.8125rem; margin-top: 0.5rem; font-weight: 500;">Điền thông tin chi tiết để cập nhật vào hệ thống tài chính.</p>
    </div>

    <form action="/index.php?controller=expense&action=store" method="POST">
        <div style="display: flex; flex-direction: column; gap: 1.75rem;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div>
                    <label style="display: block; font-size: 0.8125rem; font-weight: 700; margin-bottom: 0.5rem; color: var(--slate-900);">Ngày lập phiếu</label>
                    <input type="date" name="expense_date" value="<?= date('Y-m-d') ?>" required style="width: 100%; padding: 0.75rem 1rem; border: var(--border-main); border-radius: 10px; font-size: 0.875rem; font-weight: 500; color: var(--slate-900);">
                </div>

                <div>
                    <label style="display: block; font-size: 0.8125rem; font-weight: 700; margin-bottom: 0.5rem; color: var(--slate-900);">Loại phiếu</label>
                    <select name="type" required style="width: 100%; padding: 0.75rem 1rem; border: var(--border-main); border-radius: 10px; font-size: 0.875rem; font-weight: 500; color: var(--slate-900);">
                        <option value="Expense">Phiếu Chi (Tiền ra)</option>
                        <option value="Income">Phiếu Thu (Tiền vào)</option>
                    </select>
                </div>
            </div>

            <div>
                <label style="display: block; font-size: 0.8125rem; font-weight: 700; margin-bottom: 0.5rem; color: var(--slate-900);">Hạng mục dịch vụ/chi phí</label>
                <select name="category" required style="width: 100%; padding: 0.75rem 1rem; border: var(--border-main); border-radius: 10px; font-size: 0.875rem; font-weight: 500; color: var(--slate-900);">
                    <option value="Thanh toán phòng">Thanh toán phòng</option>
                    <option value="Số hóa điện/nước">Số hóa điện/nước</option>
                    <option value="Lương Nhân Viên">Lương Nhân Viên</option>
                    <option value="Vật tư & Hóa phẩm">Vật tư & Hóa phẩm</option>
                    <option value="Bảo trì & Sửa chữa">Bảo trì & Sửa chữa</option>
                    <option value="Marketing">Marketing</option>
                    <option value="Khác">Khác</option>
                </select>
            </div>

            <div>
                <label style="display: block; font-size: 0.8125rem; font-weight: 700; margin-bottom: 0.5rem; color: var(--slate-900);">Số tiền thực hiện (₫)</label>
                <div style="position: relative;">
                    <input type="number" name="amount" required placeholder="0" style="width: 100%; padding: 0.75rem 1rem; border: var(--border-main); border-radius: 10px; font-size: 1.125rem; font-weight: 700; color: var(--slate-900);">
                </div>
            </div>

            <div>
                <label style="display: block; font-size: 0.8125rem; font-weight: 700; margin-bottom: 0.5rem; color: var(--slate-900);">Nội dung chi tiết</label>
                <textarea name="description" rows="3" placeholder="Nhập ghi chú chi tiết..." style="width: 100%; padding: 1rem; border: var(--border-main); border-radius: 10px; font-size: 0.875rem; font-weight: 500; color: var(--slate-900); font-family: inherit; resize: none;"></textarea>
            </div>

            <div>
                <label style="display: block; font-size: 0.8125rem; font-weight: 700; margin-bottom: 1rem; color: var(--slate-900);">Trạng thái thanh toán</label>
                <div style="display: flex; gap: 3rem;">
                    <label style="display: flex; align-items: center; gap: 0.75rem; cursor: pointer; font-size: 0.875rem; font-weight: 600; color: var(--slate-700);">
                        <input type="radio" name="status" value="Paid" checked style="accent-color: #10b981; width: 18px; height: 18px;">
                        <span>Đã thanh toán</span>
                    </label>
                    <label style="display: flex; align-items: center; gap: 0.75rem; cursor: pointer; font-size: 0.875rem; font-weight: 600; color: var(--slate-700);">
                        <input type="radio" name="status" value="Pending" style="accent-color: #f59e0b; width: 18px; height: 18px;">
                        <span>Đang chờ xử lý</span>
                    </label>
                </div>
            </div>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 3.5rem;">
            <button type="button" onclick="history.back()" style="flex: 1; padding: 0.875rem; border-radius: 12px; cursor: pointer; color: var(--slate-400); border: var(--border-main); background: transparent; font-size: 0.875rem; font-weight: 700; transition: 0.2s;">Hủy bỏ</button>
            <button type="submit" class="btn-premium" style="flex: 2; padding: 0.875rem; border-radius: 12px; font-size: 0.875rem; font-weight: 700; justify-content: center;">Hoàn tất lưu phiếu</button>
        </div>
    </form>
</div>
