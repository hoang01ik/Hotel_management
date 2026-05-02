<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2.5rem; gap: 2rem; flex-wrap: wrap;">
    <div>
        <h1 style="font-size: 1.75rem; font-weight: 700; color: var(--slate-900); letter-spacing: -0.03em;">Lịch sử đặt phòng</h1>
        <p style="color: var(--slate-500); font-size: 0.875rem; margin-top: 0.25rem;">Theo dõi hồ sơ lưu trú, thanh toán và lịch sử thuê phòng.</p>
    </div>
    
    <div style="display: flex; gap: 1rem; align-items: center; flex-wrap: wrap;">
        <form action="index.php" method="GET" style="display: flex; gap: 0.75rem; align-items: center; background: #fff; padding: 0.5rem; border-radius: 12px; border: var(--border-main); box-shadow: var(--shadow-sm);">
            <input type="hidden" name="controller" value="booking">
            <input type="hidden" name="action" value="index">
            
            <select name="room_id" onchange="this.form.submit()" style="border: none; background: transparent; font-size: 0.8125rem; font-weight: 600; color: var(--slate-700); padding: 0.25rem 0.5rem; outline: none; cursor: pointer;">
                <option value="">Tất cả phòng</option>
                <?php foreach ($rooms as $r): ?>
                <option value="<?= $r->id ?>" <?= ($selectedRoomId == $r->id) ? 'selected' : '' ?>>Phòng <?= $r->name ?></option>
                <?php endforeach; ?>
            </select>
            
            <div style="width: 1px; height: 1.5rem; background: var(--slate-100);"></div>
            
            <select name="status" onchange="this.form.submit()" style="border: none; background: transparent; font-size: 0.8125rem; font-weight: 600; color: var(--slate-700); padding: 0.25rem 0.5rem; outline: none; cursor: pointer;">
                <option value="">Tất cả trạng thái</option>
                <option value="Confirmed" <?= ($selectedStatus == 'Confirmed') ? 'selected' : '' ?>>Đã xác nhận</option>
                <option value="CheckedIn" <?= ($selectedStatus == 'CheckedIn') ? 'selected' : '' ?>>Đang ở</option>
                <option value="CheckedOut" <?= ($selectedStatus == 'CheckedOut') ? 'selected' : '' ?>>Đã trả phòng</option>
            </select>
        </form>

        <a href="index.php?controller=booking&action=create" class="btn-premium" style="padding: 0.75rem 1.5rem; border-radius: 10px;">
            <i class="fas fa-plus" style="font-size: 0.75rem;"></i> 
            <span>Đặt phòng mới</span>
        </a>
    </div>
</div>

<div class="card">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th style="padding-left: 2rem; width: 25%;">Khách hàng</th>
                    <th>Phòng</th>
                    <th>Thời gian dự kiến</th>
                    <th>Tổng giá trị</th>
                    <th>Trạng thái</th>
                    <th style="text-align: right; padding-right: 2rem;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($bookings)): ?>
                <tr>
                    <td colspan="6" style="text-align: center; color: var(--slate-400); padding: 6rem 0; font-size: 0.875rem; font-weight: 500;">
                        Chưa có dữ liệu đặt phòng trong hệ thống.
                    </td>
                </tr>
                <?php endif; ?>

                <?php foreach ($bookings as $booking): ?>
                <tr>
                    <td style="padding-left: 2rem;">
                        <div style="display: flex; align-items: center; gap: 1rem;">
                            <div style="width: 32px; height: 32px; background: var(--slate-100); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 700; color: var(--slate-600);">
                                <?= substr($booking->guest_name, 0, 1) ?>
                            </div>
                            <div>
                                <span style="font-weight: 600; color: var(--slate-900); display: block; font-size: 0.9375rem;"><?= $booking->guest_name ?></span>
                                <span style="font-size: 0.75rem; color: var(--slate-400); font-weight: 500;">#RES-<?= $booking->id ?></span>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span style="font-weight: 700; color: var(--slate-900); font-size: 0.9375rem;">P.<?= $booking->room_name ?></span>
                    </td>
                    <td>
                        <div style="display: flex; flex-direction: column; gap: 0.125rem;">
                            <span style="font-size: 0.8125rem; color: var(--slate-600); font-weight: 600;">In: <?= date('d/m/Y H:i', strtotime($booking->check_in)) ?></span>
                            <span style="font-size: 0.8125rem; color: var(--slate-400); font-weight: 500;">Out: <?= date('d/m/Y H:i', strtotime($booking->check_out)) ?></span>
                        </div>
                    </td>
                    <td>
                        <span style="color: var(--slate-900); font-weight: 700; font-size: 0.9375rem;"><?= number_format($booking->total_price, 0, ',', '.') ?> <small style="font-weight: 500; opacity: 0.5;">đ</small></span>
                    </td>
                    <td>
                        <?php 
                        $badgeClass = match($booking->status) {
                            'Confirmed' => 'badge-warning',
                            'CheckedIn' => 'badge-success',
                            'CheckedOut' => 'badge-danger',
                            default => ''
                        };
                        $statusText = match($booking->status) {
                            'Confirmed' => 'Đã xác nhận',
                            'CheckedIn' => 'Đang ở',
                            'CheckedOut' => 'Đã trả phòng',
                            default => $booking->status
                        };
                        ?>
                        <span class="badge <?= $badgeClass ?>"><?= $statusText ?></span>
                    </td>
                    <td style="text-align: right; padding-right: 2rem;">
                         <div style="display: flex; gap: 1rem; justify-content: flex-end; align-items: center;">
                            <?php if ($booking->status == 'CheckedIn'): ?>
                            <a href="index.php?controller=booking&action=checkout&id=<?= $booking->id ?>" style="color: #ef4444; text-decoration: none; font-size: 0.8125rem; font-weight: 700; padding: 0.4rem 0.8rem; border-radius: 8px; background: #fef2f2; border: 1px solid #fee2e2;">Trả phòng</a>
                            <?php endif; ?>
                            <button class="btn-secondary" style="width: 32px; height: 32px; border-radius: 8px; padding: 0; display: flex; align-items: center; justify-content: center; color: var(--slate-400);">
                                <i class="fas fa-print" style="font-size: 0.875rem;"></i>
                            </button>
                         </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
