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

<div class="glass" style="padding: 2rem; margin-top: 2rem; min-height: 400px;">
    <h3 style="font-size: 1rem; font-weight: 700; margin-bottom: 2rem; color: var(--text-primary);">Phân tích doanh thu hàng tháng</h3>
    <canvas id="revenueChart" style="max-height: 350px;"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('revenueChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Tháng 1', 'Tháng 2', 'Tháng 3', 'Tháng 4', 'Tháng 5', 'Tháng 6'],
                datasets: [{
                    label: 'Doanh thu (Triệu VNĐ)',
                    data: [12, 19, 15, 25, 22, 30],
                    borderColor: '#4f46e5',
                    backgroundColor: 'rgba(79, 70, 229, 0.1)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 3,
                    pointRadius: 4,
                    pointBackgroundColor: '#4f46e5'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(255, 255, 255, 0.05)' },
                        ticks: { color: '#94a3b8' }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { color: '#94a3b8' }
                    }
                }
            }
        });
    });
</script>
