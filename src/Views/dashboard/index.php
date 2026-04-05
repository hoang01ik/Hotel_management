<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card glass">
        <span class="stat-label">Tổng số phòng</span>
        <span class="stat-value"><?= $stats['totalRooms'] ?></span>
        <div class="stat-trend trend-up">
            <i class="fas fa-caret-up"></i>
            <span>+2% so với tháng trước</span>
        </div>
    </div>
    <div class="stat-card glass">
        <span class="stat-label">Phòng đang có khách</span>
        <span class="stat-value"><?= $stats['occupiedRooms'] ?></span>
        <div class="stat-trend trend-up">
            <i class="fas fa-caret-up"></i>
            <span>85% hiệu suất</span>
        </div>
    </div>
    <div class="stat-card glass">
        <span class="stat-label">Phòng trống</span>
        <span class="stat-value"><?= $stats['availableRooms'] ?></span>
        <div class="stat-trend trend-down">
            <i class="fas fa-caret-down"></i>
            <span>-5% so với hôm qua</span>
        </div>
    </div>
    <div class="stat-card glass">
        <span class="stat-label">Doanh thu hôm nay</span>
        <span class="stat-value"><?= $stats['dailyRevenue'] ?></span>
        <div class="stat-trend trend-up">
            <i class="fas fa-caret-up"></i>
            <span>+12% so với hôm qua</span>
        </div>
    </div>
</div>

<!-- Main Activity -->
<div class="glass" style="padding: 2rem; margin-top: 2rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h2 style="font-size: 1.25rem; font-weight: 600;">Đặt phòng gần đây</h2>
        <a href="/bookings" style="color: var(--primary); text-decoration: none; font-size: 0.875rem; font-weight: 500;">Xem tất cả</a>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Tên khách</th>
                    <th>Số phòng</th>
                    <th>Ngày Check-in</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentBookings as $booking): ?>
                <tr>
                    <td>
                        <div style="display: flex; align-items: center; gap: 0.75rem;">
                            <div style="width: 28px; height: 28px; border-radius: 50%; background: #1e293b; display: flex; align-items: center; justify-content: center; font-size: 0.65rem; font-weight: bold; color: var(--text-muted);">
                                <?= substr($booking->guest_name, 0, 1) ?>
                            </div>
                            <span><?= $booking->guest_name ?></span>
                        </div>
                    </td>
                    <td style="font-weight: 600;">P. <?= $booking->room_name ?></td>
                    <td><?= $booking->check_in ?></td>
                    <td>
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
                    <td>
                        <button class="glass" style="padding: 0.5rem; border: none; cursor: pointer; color: var(--text-muted);"><i class="fas fa-ellipsis-h"></i></button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
