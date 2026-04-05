<div class="stats-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-bottom: 2rem;">
    <div class="stat-card glass">
        <span class="stat-label">Tổng doanh thu lũy kế</span>
        <span class="stat-value"><?= $totalRevenue ?></span>
        <div class="stat-trend trend-up">
            <i class="fas fa-caret-up"></i>
            <span>Dựa trên hệ thống lưu trú</span>
        </div>
    </div>
    <div class="stat-card glass">
        <span class="stat-label">Thuế GTGT (VAT <?= $vatRate ?>%) dự tính</span>
        <?php 
            $revValue = (float)str_replace(['.', '₫', ','], '', $totalRevenue);
            $vatAmt = $revValue * ($vatRate / 100); // Assuming Net prices stored
        ?>
        <span class="stat-value" style="color: var(--danger);"><?= number_format($vatAmt) ?> ₫</span>
        <div class="stat-trend" style="color: var(--text-muted);">
            <i class="fas fa-info-circle"></i>
            <span>Thuế suất 8% năm 2026</span>
        </div>
    </div>
    <div class="stat-card glass">
        <span class="stat-label">Doanh thu thực nhận (Net)</span>
        <span class="stat-value" style="color: var(--success);"><?= number_format($revValue - $vatAmt) ?> ₫</span>
        <div class="stat-trend trend-up">
            <i class="fas fa-check-circle"></i>
            <span>Lợi nhuận trước chi phí</span>
        </div>
    </div>
</div>

<div class="report-sections" style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
    <!-- Main Charts -->
    <div style="display: flex; flex-direction: column; gap: 2rem;">
        <div class="glass" style="padding: 2rem; min-height: 400px;">
            <h3 style="font-size: 1.1rem; font-weight: 700; margin-bottom: 2rem; color: var(--text-primary);">
                <i class="fas fa-chart-line" style="margin-right: 0.5rem; color: var(--primary);"></i> Phân tích doanh thu hàng tháng (Triệu VNĐ)
            </h3>
            <canvas id="revenueChart" style="max-height: 350px;"></canvas>
        </div>

        <div class="glass" style="padding: 2rem;">
            <h3 style="font-size: 1.1rem; font-weight: 700; margin-bottom: 1.5rem; color: var(--text-primary);">
                <i class="fas fa-table" style="margin-right: 0.5rem; color: var(--accent);"></i> Kiểm kê doanh thu Năm
            </h3>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 2px solid var(--border-light); text-align: left;">
                        <th style="padding: 1rem;">Năm</th>
                        <th style="padding: 1rem;">Tổng doanh thu</th>
                        <th style="padding: 1rem;">VAT (8%)</th>
                        <th style="padding: 1rem;">Net</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($yearlyStats as $y): ?>
                    <tr style="border-bottom: 1px solid var(--border-light);">
                        <td style="padding: 1rem; font-weight: 700;">202<?= $y['year'] ?></td>
                        <td style="padding: 1rem; color: var(--primary); font-weight: 600;"><?= number_format($y['total']) ?> ₫</td>
                        <td style="padding: 1rem; color: var(--danger);"><?= number_format($y['total'] * 0.08) ?> ₫</td>
                        <td style="padding: 1rem; color: var(--success); font-weight: 700;"><?= number_format($y['total'] * 0.92) ?> ₫</td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Side Stats (Day/Week) -->
    <div style="display: flex; flex-direction: column; gap: 2rem;">
        <div class="glass" style="padding: 1.5rem;">
            <h3 style="font-size: 1rem; font-weight: 700; margin-bottom: 1rem; color: var(--text-primary);">Doanh thu tuần (Tháng này)</h3>
            <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                <?php foreach ($weeklyStats as $w): ?>
                <div style="background: rgba(255,255,255,0.03); padding: 1rem; border-radius: 0.5rem; display: flex; justify-content: space-between;">
                    <span style="font-size: 0.85rem; color: var(--text-muted);">Tuần <?= $w['week'] ?> của năm</span>
                    <span style="font-weight: 700; color: var(--primary);"><?= number_format($w['total']) ?> ₫</span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="glass" style="padding: 1.5rem;">
            <h3 style="font-size: 1rem; font-weight: 700; margin-bottom: 1rem; color: var(--text-primary);">Dòng tiền hằng ngày</h3>
            <div class="daily-list" style="max-height: 400px; overflow-y: auto; padding-right: 0.5rem;">
                <?php foreach (array_reverse($dailyStats) as $d): ?>
                <div style="display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid rgba(255,255,255,0.05); font-size: 0.85rem;">
                    <span>Ngày <?= $d['day'] ?></span>
                    <span style="font-weight: 600;"><?= number_format($d['total']) ?> ₫</span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('revenueChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?= json_encode($labels) ?>,
                datasets: [{
                    label: 'Doanh thu Net (Triệu VNĐ)',
                    data: <?= json_encode($values) ?>,
                    borderColor: '#4f46e5',
                    backgroundColor: 'rgba(79, 70, 229, 0.1)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 3,
                    pointRadius: 6,
                    pointHoverRadius: 8,
                    pointBackgroundColor: '#4f46e5'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(255, 255, 255, 0.05)' },
                        ticks: { 
                            color: '#94a3b8',
                            callback: value => value + 'M'
                        }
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
