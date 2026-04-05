<div style="margin-bottom: 3rem;">
    <h1 style="font-size: 1.75rem; font-weight: 700; color: var(--slate-900); letter-spacing: -0.03em;">Tổng quan quản trị</h1>
    <p style="color: var(--slate-500); font-size: 0.875rem; margin-top: 0.25rem;">Chào mừng quay trở lại. Đây là tình hình kinh doanh của LuxHome hôm nay.</p>
</div>

<div class="stats-grid" style="margin-bottom: 3rem; display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem;">
    <div class="stat-card" style="padding: 1.5rem; background: #fff; border: var(--border-main); border-radius: var(--radius-md); box-shadow: var(--shadow-sm);">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <span class="stat-label" style="font-size: 0.8125rem; color: var(--slate-500); font-weight: 600;">Hệ thống phòng</span>
                <div class="stat-value" style="font-size: 1.5rem; font-weight: 700; color: var(--slate-900); margin-top: 0.25rem;"><?= $stats['totalRooms'] ?> <small style="font-size: 0.8125rem; font-weight: 600; opacity: 0.5;">PHÒNG TỔNG</small></div>
            </div>
            <div style="width: 40px; height: 40px; background: #eff6ff; color: #2563eb; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-hotel" style="font-size: 1.1rem;"></i>
            </div>
        </div>
        <div class="stat-trend trend-up" style="margin-top: 1rem; font-size: 0.75rem; font-weight: 600; color: var(--success); display: flex; align-items: center; gap: 4px;">
            <i class="fas fa-caret-up"></i> <span>2.4% so với kỳ trước</span>
        </div>
    </div>

    <div class="stat-card" style="padding: 1.5rem; background: #fff; border: var(--border-main); border-radius: var(--radius-md); box-shadow: var(--shadow-sm);">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <span class="stat-label" style="font-size: 0.8125rem; color: var(--slate-500); font-weight: 600;">Đang có khách</span>
                <div class="stat-value" style="font-size: 1.5rem; font-weight: 700; color: var(--slate-900); margin-top: 0.25rem;"><?= $stats['occupiedRooms'] ?> <small style="font-size: 0.8125rem; font-weight: 600; opacity: 0.5;">/ <?= $stats['totalRooms'] ?></small></div>
            </div>
            <div style="width: 40px; height: 40px; background: #ecfdf5; color: #059669; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-bed" style="font-size: 1.1rem;"></i>
            </div>
        </div>
        <div class="stat-trend trend-up" style="margin-top: 1rem; font-size: 0.75rem; font-weight: 600; color: var(--success); display: flex; align-items: center; gap: 4px;">
            <i class="fas fa-check"></i> <span><?= round(($stats['occupiedRooms']/$stats['totalRooms'])*100) ?>% Lắp đầy</span>
        </div>
    </div>

    <div class="stat-card" style="padding: 1.5rem; background: #fff; border: var(--border-main); border-radius: var(--radius-md); box-shadow: var(--shadow-sm);">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <span class="stat-label" style="font-size: 0.8125rem; color: var(--slate-500); font-weight: 600;">Doanh thu ngày</span>
                <div class="stat-value" style="font-size: 1.5rem; font-weight: 700; color: var(--slate-900); margin-top: 0.25rem;"><?= number_format(floatval(str_replace(['.', ','], '', $stats['dailyRevenue'])), 0, ',', '.') ?> <small style="font-size: 0.8125rem; font-weight: 600; opacity: 0.5;">VNĐ</small></div>
            </div>
            <div style="width: 40px; height: 40px; background: #fffbeb; color: #d97706; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-wallet" style="font-size: 1.1rem;"></i>
            </div>
        </div>
        <div class="stat-trend trend-up" style="margin-top: 1rem; font-size: 0.75rem; font-weight: 600; color: var(--success); display: flex; align-items: center; gap: 4px;">
            <i class="fas fa-arrow-up"></i> <span>12.4% Tăng trưởng</span>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header" style="padding: 1.5rem 1.75rem; border-bottom: var(--border-main); display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h3 style="font-size: 1.125rem; font-weight: 700; color: var(--slate-900);">Hoạt động gần đây</h3>
            <p style="font-size: 0.8125rem; color: var(--slate-500); font-weight: 500; margin-top: 0.125rem;">Theo dõi nhanh các sự kiện mới nhất trong khu nghỉ.</p>
        </div>
        <a href="index.php?controller=booking" class="btn-secondary" style="font-size: 0.8125rem; font-weight: 600; padding: 0.5rem 1rem; border-radius: var(--radius-sm); border: var(--border-main); background: #fff; text-decoration: none; color: var(--slate-600);">Xem tất cả</a>
    </div>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th style="padding-left: 2rem;">Khách hàng</th>
                    <th>Phòng</th>
                    <th>Check-in</th>
                    <th style="text-align: right; padding-right: 2rem;">Trạng thái</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentBookings as $booking): ?>
                <tr>
                    <td style="padding-left: 2rem;">
                        <div style="display: flex; align-items: center; gap: 1rem;">
                            <div style="width: 32px; height: 32px; border-radius: 50%; background: var(--slate-100); display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 700; color: var(--slate-600);">
                                <?= substr($booking->guest_name, 0, 1) ?>
                            </div>
                            <div>
                                <span style="font-weight: 600; color: var(--slate-900); display: block;"><?= $booking->guest_name ?></span>
                                <span style="font-size: 0.7rem; color: var(--slate-400); font-weight: 500;">PATRON_ID_<?= $booking->id ?></span>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span style="font-weight: 700; color: var(--slate-900); font-size: 0.875rem;">P.<?= $booking->room_name ?></span>
                    </td>
                    <td>
                        <span style="color: var(--slate-500); font-size: 0.8125rem; font-weight: 500;"><?= date('H:i - d/m/Y', strtotime($booking->check_in)) ?></span>
                    </td>
                    <td style="text-align: right; padding-right: 2rem;">
                         <?php 
                         $badgeClass = match($booking->status) {
                             'Confirmed' => 'badge-warning',
                             'CheckedIn' => 'badge-success',
                             'Stayover' => 'badge-info',
                             default => ''
                         };
                         ?>
                         <span class="badge <?= $badgeClass ?>"><?= $booking->status ?></span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
