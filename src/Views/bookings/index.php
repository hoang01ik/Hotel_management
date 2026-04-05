<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h2 style="font-size: 1.25rem; font-weight: 600;">Lịch sử & Đặt phòng hiện tại</h2>
    <button class="glass" style="padding: 0.75rem 1.5rem; background: var(--primary); color: #fff; border: none; border-radius: 0.75rem; font-weight: 600; cursor: pointer;">
        <i class="fas fa-calendar-plus"></i> Đặt phòng mới
    </button>
</div>

<div class="glass" style="padding: 2rem;">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Khách hàng</th>
                    <th>Phòng</th>
                    <th>Check-in</th>
                    <th>Check-out</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($bookings)): ?>
                <tr>
                    <td colspan="7" style="text-align: center; color: var(--text-muted); padding: 3rem;">
                        Chưa có dữ liệu đặt phòng.
                    </td>
                </tr>
                <?php endif; ?>

                <?php foreach ($bookings as $booking): ?>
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
                    <td><?= $booking->check_out ?></td>
                    <td style="color: var(--accent); font-weight: 500;"><?= number_format($booking->total_price) ?> ₫</td>
                    <td>
                        <?php 
                        $badgeClass = match($booking->status) {
                            'Confirmed' => 'badge-warning',
                            'CheckedIn' => 'badge-success',
                            'CheckedOut' => 'badge-danger',
                            default => ''
                        };
                        ?>
                        <span class="badge <?= $badgeClass ?>"><?= $booking->status ?></span>
                    </td>
                    <td>
                        <div style="display: flex; gap: 0.5rem;">
                            <?php if ($booking->status == 'CheckedIn'): ?>
                            <a href="index.php?controller=booking&action=checkout&id=<?= $booking->id ?>" class="glass" style="padding: 0.5rem 0.75rem; text-decoration: none; font-size: 0.75rem; color: var(--primary);">
                                <i class="fas fa-sign-out-alt"></i> Trả phòng
                            </a>
                            <?php endif; ?>
                            <button class="glass" style="padding: 0.5rem; border: none; cursor: pointer; color: var(--text-muted);"><i class="fas fa-print"></i></button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
