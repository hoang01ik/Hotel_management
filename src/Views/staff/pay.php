<div style="max-width: 800px; margin: 0 auto;">
    <div style="margin-bottom: 2rem;">
        <a href="index.php?controller=staff" style="text-decoration: none; color: var(--slate-500); font-weight: 600; font-size: 0.875rem; display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem;">
            <i class="fas fa-arrow-left"></i> Quay lại danh sách
        </a>
        <h1 style="font-size: 1.75rem; font-weight: 700; color: var(--slate-900); letter-spacing: -0.03em;">Lập phiếu chi lương</h1>
        <p style="color: var(--slate-500); font-size: 0.875rem; margin-top: 0.25rem;">Xác nhận thông tin thanh toán lương cho nhân sự.</p>
    </div>

    <div class="card" style="padding: 2.5rem; box-shadow: var(--shadow-lg);">
        <form action="index.php?controller=staff&action=processPayment" method="POST">
            <input type="hidden" name="staff_id" value="<?= $member->id ?>">
            
            <div style="display: flex; align-items: center; gap: 1.5rem; margin-bottom: 2.5rem; padding: 1.5rem; background: var(--slate-50); border-radius: 16px; border: var(--border-main);">
                <div style="width: 64px; height: 64px; background: #fff; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: 700; color: var(--slate-900); border: var(--border-main); box-shadow: var(--shadow-sm);">
                    <?= substr($member->name, 0, 1) ?>
                </div>
                <div>
                    <h3 style="font-size: 1.125rem; font-weight: 700; color: var(--slate-900); margin: 0;"><?= $member->name ?></h3>
                    <p style="color: var(--slate-500); font-size: 0.875rem; margin: 0.25rem 0 0 0; font-weight: 500;"><?= $member->position ?> • <?= strtoupper($member->role) ?></p>
                </div>
                <div style="margin-left: auto; text-align: right;">
                    <span style="display: block; font-size: 0.75rem; color: var(--slate-400); font-weight: 700; text-transform: uppercase; margin-bottom: 0.25rem;">Lương cơ bản</span>
                    <span style="font-size: 1.25rem; font-weight: 800; color: var(--primary);"><?= number_format((float)str_replace(',', '', $member->salary), 0, ',', '.') ?> đ</span>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 2rem;">
                <div class="form-group">
                    <label style="display: block; font-size: 0.8125rem; font-weight: 700; color: var(--slate-700); margin-bottom: 0.625rem;">Thanh toán cho tháng</label>
                    <input type="text" name="month" value="<?= $currentMonth ?>" class="form-control" placeholder="MM/YYYY" required style="width: 100%; padding: 0.75rem 1rem; border-radius: 10px; border: var(--border-main); font-size: 0.9375rem; font-weight: 500; background: var(--slate-50);">
                </div>
                
                <div class="form-group">
                    <label style="display: block; font-size: 0.8125rem; font-weight: 700; color: var(--slate-700); margin-bottom: 0.625rem;">Ngày thực hiện chi</label>
                    <input type="date" name="payment_date" value="<?= date('Y-m-d') ?>" class="form-control" required style="width: 100%; padding: 0.75rem 1rem; border-radius: 10px; border: var(--border-main); font-size: 0.9375rem; font-weight: 500;">
                </div>
            </div>

            <div style="margin-bottom: 2rem; padding: 1.5rem; background: #fffbeb; border: 1px solid #fde68a; border-radius: 16px;">
                <h4 style="font-size: 0.875rem; font-weight: 700; color: #92400e; margin-bottom: 1.25rem; display: flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-gift"></i> Thưởng / Phạt & Điều chỉnh lương
                </h4>
                
                <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem;">
                    <div class="form-group">
                        <label style="display: block; font-size: 0.75rem; font-weight: 700; color: #92400e; margin-bottom: 0.5rem;">Chi tiết các mục (Lý do, số buổi, đơn giá...)</label>
                        <textarea name="adjustment_reason" id="adjustment_reason" rows="3" class="form-control" style="width: 100%; padding: 0.75rem 1rem; border-radius: 10px; border: 1px solid #fcd34d; font-size: 0.875rem; background: #fff; line-height: 1.5;" placeholder="Ví dụ: &#10;- Đi muộn: 4 buổi * 70k = -280.000&#10;- Thưởng chuyên cần: +500.000"></textarea>
                    </div>
                    <div class="form-group">
                        <label style="display: block; font-size: 0.75rem; font-weight: 700; color: #92400e; margin-bottom: 0.5rem;">Tổng số tiền điều chỉnh (+/-)</label>
                        <div style="position: relative;">
                            <input type="number" name="adjustment_amount" id="adjustment_amount" value="0" class="form-control" style="width: 100%; padding: 0.75rem 2.5rem 0.75rem 1rem; border-radius: 10px; border: 1px solid #fcd34d; font-size: 1.125rem; font-weight: 800; background: #fff; color: #92400e;" oninput="updateTotal()">
                            <span style="position: absolute; right: 0.75rem; top: 50%; transform: translateY(-50%); font-weight: 700; color: #f59e0b;">₫</span>
                        </div>
                        <p style="margin-top: 0.5rem; font-size: 0.7rem; color: #b45309; font-weight: 600; line-height: 1.4;">
                            <i class="fas fa-info-circle"></i> Nhập số dương để thưởng, số âm để phạt.
                        </p>
                    </div>
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 2.5rem;">
                <label style="display: block; font-size: 0.8125rem; font-weight: 700; color: var(--slate-700); margin-bottom: 0.625rem;">Tổng số tiền thực nhận</label>
                <div style="position: relative;">
                    <input type="number" name="amount" id="final_amount" value="<?= (float)str_replace(',', '', $member->salary) ?>" class="form-control" required style="width: 100%; padding: 1.25rem 3rem 1.25rem 1.25rem; border-radius: 12px; border: 2px solid var(--primary); font-size: 1.5rem; font-weight: 900; color: var(--slate-900); transition: 0.2s; background: #f0f7ff;">
                    <span style="position: absolute; right: 1.25rem; top: 50%; transform: translateY(-50%); font-weight: 800; color: var(--primary);">VNĐ</span>
                </div>
                <div id="salary-breakdown" style="margin-top: 0.75rem; font-size: 0.8125rem; color: var(--slate-500); font-weight: 500;">
                    Cơ bản: <?= number_format((float)str_replace(',', '', $member->salary), 0, ',', '.') ?> đ
                </div>
            </div>

            <script>
            function updateTotal() {
                const baseSalary = <?= (float)str_replace(',', '', $member->salary) ?>;
                const adjustment = parseFloat(document.getElementById('adjustment_amount').value) || 0;
                const finalAmount = baseSalary + adjustment;
                document.getElementById('final_amount').value = finalAmount;
                
                const breakdown = document.getElementById('salary-breakdown');
                const formattedBase = new Intl.NumberFormat('vi-VN').format(baseSalary);
                const formattedAdj = new Intl.NumberFormat('vi-VN').format(adjustment);
                breakdown.innerHTML = `Cơ bản: ${formattedBase} đ ${adjustment >= 0 ? '+' : ''} ${formattedAdj} đ`;
            }
            </script>

            <div style="display: flex; gap: 1rem; justify-content: flex-end; padding-top: 2rem; border-top: var(--border-main);">
                <a href="index.php?controller=staff" class="btn-secondary" style="padding: 0.75rem 2rem; border-radius: 12px; font-weight: 600; text-decoration: none; display: flex; align-items: center; gap: 0.5rem;">Hủy bỏ</a>
                <button type="submit" class="btn-premium" style="padding: 0.75rem 2.5rem; border-radius: 12px; font-weight: 700; display: flex; align-items: center; gap: 0.75rem; cursor: pointer;">
                    <i class="fas fa-check-circle"></i> Xác nhận chi lương
                </button>
            </div>
        </form>
    </div>
</div>

<style>
.form-control:focus {
    border-color: var(--primary) !important;
    outline: none;
    box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
}
</style>
