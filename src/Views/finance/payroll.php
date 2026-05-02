<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2.5rem;">
    <div>
        <h1 style="font-size: 1.75rem; font-weight: 700; color: var(--slate-900); letter-spacing: -0.03em;">Quản lý lương nhân viên</h1>
        <p style="color: var(--slate-500); font-size: 0.875rem; margin-top: 0.25rem;">Danh sách bảng lương tháng <?= $currentMonth ?>.</p>
    </div>
    <a href="/Finance" class="btn-secondary" style="padding: 0.75rem 1.25rem; border-radius: 10px; display: flex; align-items: center; gap: 0.625rem; font-weight: 600; text-decoration: none;">
        <i class="fas fa-arrow-left"></i> Quay lại
    </a>
</div>

<div class="card" style="padding: 0;">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th style="padding-left: 2rem;">Nhân viên</th>
                    <th>Chức vụ</th>
                    <th>Lương cơ bản</th>
                    <th>Thưởng</th>
                    <th>Phạt</th>
                    <th>Thực nhận</th>
                    <th>Trạng thái</th>
                    <th style="text-align: right; padding-right: 2rem;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($payrolls)): ?>
                <tr>
                    <td colspan="8" style="text-align: center; color: var(--slate-400); padding: 4rem 0;">Không có dữ liệu nhân viên để tính lương.</td>
                </tr>
                <?php endif; ?>
                <?php foreach ($payrolls as $p): ?>
                <tr>
                    <td style="padding-left: 2rem;">
                        <div style="font-weight: 700; color: var(--slate-900);"><?= $p->staff_name ?></div>
                        <div style="font-size: 0.75rem; color: var(--slate-500);"><?= $p->month ?></div>
                    </td>
                    <td>
                        <span class="badge" style="background: var(--slate-100); color: var(--slate-600); border: none;"><?= $p->position ?></span>
                    </td>
                    <td style="font-weight: 600; color: var(--slate-600);">
                        <?= number_format($p->amount, 0, ',', '.') ?> đ
                    </td>
                    
                    <?php if ($p->status === 'Pending'): ?>
                        <!-- Hidden form for this row -->
                        <form id="form-<?= $p->id ?>" action="/Finance/updatePayroll" method="POST" style="display:none;">
                            <input type="hidden" name="id" value="<?= $p->id ?>">
                        </form>

                        <td>
                            <input type="number" name="bonus" form="form-<?= $p->id ?>" value="<?= $p->bonus ?>" style="width: 120px; padding: 0.5rem; border: 1px solid var(--slate-200); border-radius: 6px; font-weight: 700; color: #10b981; margin-bottom: 0.5rem; display: block;">
                            <textarea name="bonus_reason" form="form-<?= $p->id ?>" placeholder="Các mục thưởng (mỗi mục 1 dòng)..." style="width: 120px; height: 60px; padding: 0.4rem; border: 1px solid var(--slate-100); border-radius: 6px; font-size: 0.75rem; color: var(--slate-600); resize: vertical; font-family: inherit;"><?= htmlspecialchars($p->bonus_reason ?? '') ?></textarea>
                        </td>
                        <td>
                            <input type="number" name="penalty" form="form-<?= $p->id ?>" value="<?= $p->penalty ?>" style="width: 120px; padding: 0.5rem; border: 1px solid var(--slate-200); border-radius: 6px; font-weight: 700; color: #ef4444; margin-bottom: 0.5rem; display: block;">
                            <textarea name="penalty_reason" form="form-<?= $p->id ?>" placeholder="Các mục phạt (mỗi mục 1 dòng)..." style="width: 120px; height: 60px; padding: 0.4rem; border: 1px solid var(--slate-100); border-radius: 6px; font-size: 0.75rem; color: var(--slate-600); resize: vertical; font-family: inherit;"><?= htmlspecialchars($p->penalty_reason ?? '') ?></textarea>
                        </td>
                        <td style="font-weight: 800; color: var(--slate-900);">
                            <?= number_format($p->getNetAmount(), 0, ',', '.') ?> đ
                        </td>
                        <td>
                            <span class="badge badge-warning" style="padding: 0.375rem 0.75rem; border-radius: 8px;">
                                <i class="fas fa-clock"></i> Chờ
                            </span>
                        </td>
                        <td style="text-align: right; padding-right: 2rem; display: flex; gap: 0.5rem; justify-content: flex-end; align-items: center; border: none;">
                            <button type="submit" form="form-<?= $p->id ?>" class="btn-secondary" style="padding: 0.5rem; border-radius: 8px; cursor: pointer;" title="Lưu thưởng/phạt">
                                <i class="fas fa-save"></i>
                            </button>
                            <a href="/Finance/paySalary?id=<?= $p->id ?>" class="btn-premium" style="padding: 0.5rem 1rem; font-size: 0.75rem; border-radius: 8px; text-decoration: none;" onclick="return confirm('Xác nhận thanh toán lương cho nhân viên này?')">
                                <i class="fas fa-money-bill-wave"></i> Thanh toán
                            </a>
                        </td>
                    <?php else: ?>
                        <td>
                            <span style="color: #10b981; font-weight: 600;">+<?= number_format($p->bonus, 0, ',', '.') ?> đ</span>
                            <?php if ($p->bonus_reason): ?>
                                <div style="font-size: 0.7rem; color: var(--slate-400); max-width: 150px; line-height: 1.4;"><?= nl2br(htmlspecialchars($p->bonus_reason)) ?></div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span style="color: #ef4444; font-weight: 600;">-<?= number_format($p->penalty, 0, ',', '.') ?> đ</span>
                            <?php if ($p->penalty_reason): ?>
                                <div style="font-size: 0.7rem; color: var(--slate-400); max-width: 150px; line-height: 1.4;"><?= nl2br(htmlspecialchars($p->penalty_reason)) ?></div>
                            <?php endif; ?>
                        </td>
                        <td style="font-weight: 800; color: var(--slate-900);">
                            <?= number_format($p->getNetAmount(), 0, ',', '.') ?> đ
                        </td>
                        <td>
                            <span class="badge badge-success" style="padding: 0.375rem 0.75rem; border-radius: 8px;">
                                <i class="fas fa-check-circle"></i> Đã trả
                            </span>
                            <div style="font-size: 0.65rem; color: var(--slate-400); margin-top: 0.25rem;"><?= date('d/m/Y', strtotime($p->paid_at)) ?></div>
                        </td>
                        <td style="text-align: right; padding-right: 2rem;">
                            <button class="btn-secondary" style="padding: 0.5rem 1rem; font-size: 0.75rem; border-radius: 8px; cursor: not-allowed; opacity: 0.6;" disabled>
                                <i class="fas fa-check"></i> Hoàn tất
                            </button>
                        </td>
                    <?php endif; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
