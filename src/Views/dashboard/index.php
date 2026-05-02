<div style="margin-bottom: 3rem;">
    <h1 style="font-size: 1.75rem; font-weight: 700; color: var(--slate-900); letter-spacing: -0.03em;">Tổng quan quản trị</h1>
    <p style="color: var(--slate-500); font-size: 0.875rem; margin-top: 0.25rem;">Chào mừng quay trở lại. Đây là tình hình kinh doanh của LuxHome hôm nay.</p>
</div>

<div class="stats-grid" style="margin-bottom: 3rem; display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
    <div class="stat-card" style="padding: 1.75rem; background: #fff; border: 1px solid #f1f5f9; border-radius: 20px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02), 0 2px 4px -1px rgba(0,0,0,0.01); transition: transform 0.2s ease, box-shadow 0.2s ease; cursor: default;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <span class="stat-label" style="font-size: 0.75rem; color: var(--slate-500); font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em;">Hệ thống phòng</span>
                <div class="stat-value" style="font-size: 1.875rem; font-weight: 800; color: var(--slate-900); margin-top: 0.5rem; display: flex; align-items: baseline; gap: 0.5rem;">
                    <?= $stats['totalRooms'] ?> 
                    <small style="font-size: 0.75rem; font-weight: 700; color: var(--slate-400);">TỔNG CỘNG</small>
                </div>
            </div>
            <div style="width: 48px; height: 48px; background: #f0f7ff; color: #3b82f6; border-radius: 14px; display: flex; align-items: center; justify-content: center; box-shadow: inset 0 0 0 1px rgba(59, 130, 246, 0.1);">
                <i class="fas fa-hotel" style="font-size: 1.25rem;"></i>
            </div>
        </div>
        <div class="stat-trend" style="margin-top: 1.25rem; font-size: 0.8125rem; font-weight: 600; color: #10b981; display: flex; align-items: center; gap: 6px;">
            <div style="width: 20px; height: 20px; border-radius: 50%; background: rgba(16, 185, 129, 0.1); display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-arrow-trend-up" style="font-size: 0.65rem;"></i>
            </div>
            <span>2.4% so với tháng trước</span>
        </div>
    </div>

    <div class="stat-card" style="padding: 1.75rem; background: #fff; border: 1px solid #f1f5f9; border-radius: 20px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02), 0 2px 4px -1px rgba(0,0,0,0.01); transition: transform 0.2s ease, box-shadow 0.2s ease; cursor: default;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <span class="stat-label" style="font-size: 0.75rem; color: var(--slate-500); font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em;">Công suất phòng</span>
                <div class="stat-value" style="font-size: 1.875rem; font-weight: 800; color: var(--slate-900); margin-top: 0.5rem; display: flex; align-items: baseline; gap: 0.5rem;">
                    <?= $stats['occupiedRooms'] ?> 
                    <small style="font-size: 0.75rem; font-weight: 700; color: var(--slate-400);">/ <?= $stats['totalRooms'] ?> ĐANG Ở</small>
                </div>
            </div>
            <div style="width: 48px; height: 48px; background: #f0fdf4; color: #22c55e; border-radius: 14px; display: flex; align-items: center; justify-content: center; box-shadow: inset 0 0 0 1px rgba(34, 197, 94, 0.1);">
                <i class="fas fa-door-open" style="font-size: 1.25rem;"></i>
            </div>
        </div>
        <div class="stat-trend" style="margin-top: 1.25rem; font-size: 0.8125rem; font-weight: 600; color: #22c55e; display: flex; align-items: center; gap: 6px;">
             <?php $occupancy = $stats['totalRooms'] > 0 ? round(($stats['occupiedRooms']/$stats['totalRooms'])*100) : 0; ?>
             <div style="flex: 1; height: 6px; background: #f1f5f9; border-radius: 10px; overflow: hidden;">
                 <div style="width: <?= $occupancy ?>%; height: 100%; background: #22c55e; border-radius: 10px;"></div>
             </div>
             <span style="min-width: 40px; text-align: right;"><?= $occupancy ?>%</span>
        </div>
    </div>

    <div class="stat-card" style="padding: 1.75rem; background: #fff; border: 1px solid #f1f5f9; border-radius: 20px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02), 0 2px 4px -1px rgba(0,0,0,0.01); transition: transform 0.2s ease, box-shadow 0.2s ease; cursor: default;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <span class="stat-label" style="font-size: 0.75rem; color: var(--slate-500); font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em;">Doanh thu ngày</span>
                <div class="stat-value" style="font-size: 1.875rem; font-weight: 800; color: #0f172a; margin-top: 0.5rem; display: flex; align-items: baseline; gap: 0.35rem;">
                    <?= number_format((float)str_replace(',', '', $stats['dailyRevenue']), 0, ',', '.') ?> 
                    <small style="font-size: 0.75rem; font-weight: 800; color: var(--slate-400);">VNĐ</small>
                </div>
            </div>
            <div style="width: 48px; height: 48px; background: #fffbeb; color: #f59e0b; border-radius: 14px; display: flex; align-items: center; justify-content: center; box-shadow: inset 0 0 0 1px rgba(245, 158, 11, 0.1);">
                <i class="fas fa-coins" style="font-size: 1.25rem;"></i>
            </div>
        </div>
        <div class="stat-trend" style="margin-top: 1.25rem; font-size: 0.8125rem; font-weight: 600; color: #f59e0b; display: flex; align-items: center; gap: 6px;">
            <div style="width: 20px; height: 20px; border-radius: 50%; background: rgba(245, 158, 11, 0.1); display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-chart-line" style="font-size: 0.65rem;"></i>
            </div>
            <span>Tăng trưởng 12.4% hôm nay</span>
        </div>
    </div>
</div>


<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; align-items: start;">
    <div class="card">
        <div class="card-header" style="padding: 1.5rem 1.75rem; border-bottom: var(--border-main); display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h3 style="font-size: 1.125rem; font-weight: 700; color: var(--slate-900);">Hoạt động gần đây</h3>
                <p style="font-size: 0.8125rem; color: var(--slate-500); font-weight: 500; margin-top: 0.125rem;">Theo dõi nhanh các sự kiện mới nhất.</p>
            </div>
            <a href="/Booking" class="btn-secondary" style="font-size: 0.8125rem;">Tất cả</a>
        </div>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th style="padding-left: 2rem;">Khách hàng</th>
                        <th>Phòng</th>
                        <th style="text-align: right; padding-right: 2rem;">Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentBookings as $booking): ?>
                    <tr>
                        <td style="padding-left: 2rem;">
                            <div style="font-weight: 600; color: var(--slate-900);"><?= $booking->guest_name ?></div>
                        </td>
                        <td>
                            <span style="font-weight: 700; color: var(--slate-900);">P.<?= $booking->room_name ?></span>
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

    <div style="display: flex; flex-direction: column; gap: 2rem;">
        <div class="card">
            <div class="card-header">
                <h3 style="font-size: 1rem; font-weight: 700;">Cảnh báo kho</h3>
                <span class="badge <?= $stats['lowStockCount'] > 0 ? 'badge-danger' : 'badge-success' ?>" style="font-size: 0.65rem;"><?= $stats['lowStockCount'] ?> MỤC</span>
            </div>
            <div style="padding: 1.25rem; display: flex; flex-direction: column; gap: 0.75rem;">
                <?php if (empty($lowStockItems)): ?>
                    <div style="text-align: center; padding: 1.5rem; color: var(--slate-400); font-size: 0.8125rem;">Kho hàng ổn định.</div>
                <?php else: ?>
                    <?php foreach ($lowStockItems as $item): ?>
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 1rem; border-radius: 10px; background: #fffafb; border: 1px solid #fee2e2;">
                            <div style="display: flex; align-items: center; gap: 0.75rem;">
                                <div style="width: 32px; height: 32px; border-radius: 8px; background: #fef2f2; color: #ef4444; display: flex; align-items: center; justify-content: center; font-size: 0.875rem;">
                                    <i class="fas fa-box-open"></i>
                                </div>
                                <div>
                                    <div style="font-size: 0.8125rem; font-weight: 700; color: var(--slate-900);"><?= $item->name ?></div>
                                    <div style="font-size: 0.7rem; color: var(--slate-400); font-weight: 600;">Còn <?= $item->qty ?> <?= $item->unit ?></div>
                                </div>
                            </div>
                            <a href="/Inventory/edit/<?= $item->id ?>" style="color: var(--primary); font-size: 0.75rem;"><i class="fas fa-plus-circle"></i></a>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
                <a href="/Inventory" class="btn-premium" style="width: 100%; justify-content: center; font-size: 0.75rem; background: var(--slate-900); border-radius: 10px; margin-top: 0.5rem;">QUẢN LÝ KHO VẬT TƯ</a>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 style="font-size: 1rem; font-weight: 700;">Cảnh báo hệ thống</h3>
                <i class="fas fa-bolt" style="color: var(--warning);"></i>
            </div>
            <div style="padding: 1.25rem; display: flex; flex-direction: column; gap: 1rem;">
                <?php if (empty($unreadNotis)): ?>
                    <div style="text-align: center; padding: 2rem; color: var(--slate-400); font-size: 0.8125rem;">Không có cảnh báo mới.</div>
                <?php else: ?>
                    <?php foreach ($unreadNotis as $noti): ?>
                        <div style="padding: 1rem; border-radius: 12px; border: 1px solid var(--slate-100); background: var(--slate-50); position: relative; overflow: hidden;">
                            <div style="position: absolute; left: 0; top: 0; bottom: 0; width: 4px; background: <?= $noti->type == 'danger' ? 'var(--danger)' : ($noti->type == 'warning' ? 'var(--warning)' : 'var(--info)') ?>;"></div>
                            <div style="font-size: 0.8125rem; font-weight: 700; color: var(--slate-900);"><?= htmlspecialchars($noti->title) ?></div>
                            <div style="font-size: 0.75rem; color: var(--slate-500); margin-top: 0.25rem;"><?= htmlspecialchars($noti->message) ?></div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
                <a href="/Notification" class="btn-secondary" style="width: 100%; justify-content: center; font-size: 0.75rem; margin-top: 0.5rem; border-radius: 10px;">TẤT CẢ THÔNG BÁO</a>
            </div>
        </div>
    </div>
</div>
