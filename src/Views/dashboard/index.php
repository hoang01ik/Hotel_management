<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card glass">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <span class="stat-label">Tổng số phòng</span>
            <i class="fas fa-bed" style="color: var(--primary); font-size: 1.25rem;"></i>
        </div>
        <span class="stat-value"><?= $stats['totalRooms'] ?></span>
        <div class="stat-trend trend-up">
            <i class="fas fa-caret-up"></i>
            <span>+2% so với tháng trước</span>
        </div>
    </div>
    <div class="stat-card glass">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <span class="stat-label">Đang có khách</span>
            <i class="fas fa-user-check" style="color: var(--success); font-size: 1.25rem;"></i>
        </div>
        <span class="stat-value"><?= $stats['occupiedRooms'] ?></span>
        <div class="stat-trend trend-up">
            <i class="fas fa-caret-up"></i>
            <span>85% hiệu suất</span>
        </div>
    </div>
    <div class="stat-card glass">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <span class="stat-label">Phòng trống</span>
            <i class="fas fa-door-open" style="color: var(--primary); font-size: 1.25rem;"></i>
        </div>
        <span class="stat-value"><?= $stats['availableRooms'] ?></span>
        <div class="stat-trend trend-down">
            <i class="fas fa-caret-down"></i>
            <span>-5% so với hôm qua</span>
        </div>
    </div>
    <div class="stat-card glass">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <span class="stat-label">Doanh thu</span>
            <i class="fas fa-dollar-sign" style="color: var(--warning); font-size: 1.25rem;"></i>
        </div>
        <span class="stat-value"><?= $stats['dailyRevenue'] ?></span>
        <div style="display: flex; align-items: center; gap: 0.25rem; font-size: 0.75rem; color: var(--success); font-weight: 600; margin-top: 0.5rem;">
            <i class="fas fa-arrow-up"></i>
            <span>+12.4%</span>
        </div>
    </div>
</div>

<!-- Main Activity -->
<div class="glass" style="padding: 1.5rem; margin-top: 1.5rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h2 style="font-size: 1.1rem; font-weight: 700; color: var(--text-primary);">Đặt phòng gần đây</h2>
        <a href="index.php?controller=booking" style="color: var(--primary); text-decoration: none; font-size: 0.875rem; font-weight: 600;">Xem tất cả <i class="fas fa-arrow-right" style="font-size: 0.75rem; margin-left: 0.25rem;"></i></a>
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
                            <div style="width: 28px; height: 28px; border-radius: 50%; background: #f1f5f9; display: flex; align-items: center; justify-content: center; font-size: 0.65rem; font-weight: bold; color: var(--text-muted);">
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
