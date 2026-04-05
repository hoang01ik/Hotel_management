<div class="stats-grid">
    <div class="stat-card glass">
        <span class="stat-label">Tổng lượt đặt phòng</span>
        <span class="stat-value"><?= $totalBookings ?></span>
        <div class="stat-trend trend-up">
            <i class="fas fa-caret-up"></i>
            <span>Dữ liệu thực tế</span>
        </div>
    </div>
    <div class="stat-card glass">
        <span class="stat-label">Tổng doanh thu lũy kế</span>
        <span class="stat-value"><?= $totalRevenue ?></span>
        <div class="stat-trend trend-up">
            <i class="fas fa-caret-up"></i>
            <span>Tăng trưởng mạnh</span>
        </div>
    </div>
    <div class="stat-card glass">
        <span class="stat-label">Số lượng phòng quản lý</span>
        <span class="stat-value"><?= $totalRooms ?></span>
        <div class="stat-trend trend-up">
            <i class="fas fa-caret-up"></i>
            <span>Duy trì ổn định</span>
        </div>
    </div>
</div>

<div class="glass" style="padding: 2rem; margin-top: 2rem; display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 300px;">
    <i class="fas fa-chart-pie" style="font-size: 5rem; color: var(--text-muted); margin-bottom: 2rem; opacity: 0.2;"></i>
    <h2 style="font-weight: 500; color: var(--text-muted);">Biểu đồ đang được xử lý...</h2>
    <p style="font-size: 0.875rem; color: var(--text-muted); margin-top: 1rem;">Hệ thống đang thu thập thêm dữ liệu để hiển thị biểu đồ trực quan.</p>
</div>
