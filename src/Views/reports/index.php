<div style="margin-bottom: 3rem;">
    <h1 style="font-size: 1.75rem; font-weight: 700; color: var(--slate-900); letter-spacing: -0.03em;">Báo cáo doanh thu</h1>
    <p style="color: var(--slate-500); font-size: 0.875rem; margin-top: 0.25rem;">Thống kê tổng hợp doanh thu, kiểm kê VAT và các chỉ số kinh doanh chính.</p>
</div>

<div class="stats-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-bottom: 3rem;">
    <div class="card" style="padding: 1.5rem; border-top: 4px solid var(--slate-900); position: relative;">
        <span style="color: var(--slate-500); font-size: 0.8125rem; font-weight: 600; text-transform: uppercase;">Tổng doanh thu lũy kế</span>
        <h3 style="font-size: 1.75rem; font-weight: 800; margin-top: 0.5rem; color: var(--slate-900);"><?= $totalRevenue ?></h3>
        <div style="margin-top: 0.75rem; font-size: 0.75rem; color: var(--slate-400); font-weight: 600;">Dựa trên hệ thống lưu trú</div>
    </div>
    <div class="card" style="padding: 1.5rem; border-top: 4px solid var(--danger);">
        <span style="color: var(--slate-500); font-size: 0.8125rem; font-weight: 600; text-transform: uppercase;">Thuế GTGT (VAT <?= $vatRate ?>%) dự tính</span>
        <?php 
            $revValue = (float)str_replace(['.', '₫', ','], '', $totalRevenue);
            $vatAmt = $revValue * ($vatRate / 100);
        ?>
        <h3 style="font-size: 1.75rem; font-weight: 800; margin-top: 0.5rem; color: #ef4444;"><?= number_format($vatAmt) ?> <small style="opacity: 0.5; font-weight: 500;">₫</small></h3>
        <div style="margin-top: 0.75rem; font-size: 0.75rem; color: var(--slate-400); font-weight: 600;">Thuế suất 8% cho năm 2026</div>
    </div>
    <div class="card" style="padding: 1.5rem; border-top: 4px solid var(--success);">
        <span style="color: var(--slate-500); font-size: 0.8125rem; font-weight: 600; text-transform: uppercase;">Doanh thu thực nhận (Net)</span>
        <h3 style="font-size: 1.75rem; font-weight: 800; margin-top: 0.5rem; color: #10b981;"><?= number_format($revValue - $vatAmt) ?> <small style="opacity: 0.5; font-weight: 500;">₫</small></h3>
        <div style="margin-top: 0.75rem; font-size: 0.75rem; color: var(--slate-400); font-weight: 600;">Lợi nhuận trước chi phí</div>
    </div>
</div>

<div class="report-sections" style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
    <!-- Main Charts -->
    <div style="display: flex; flex-direction: column; gap: 2rem;">
        <div class="card" style="padding: 2rem; min-height: 400px; box-shadow: var(--shadow-sm);">
            <h3 style="font-size: 1.1rem; font-weight: 700; margin-bottom: 2rem; color: var(--slate-900);">
                <i class="fas fa-chart-line" style="margin-right: 0.5rem; color: var(--slate-900);"></i> Phân tích doanh thu hàng tháng (Triệu VNĐ)
            </h3>
            <canvas id="revenueChart" style="max-height: 350px;"></canvas>
        </div>

        <div class="card" style="padding: 2rem; box-shadow: var(--shadow-sm);">
            <h3 style="font-size: 1.1rem; font-weight: 700; margin-bottom: 1.5rem; color: var(--slate-900);">
                <i class="fas fa-table" style="margin-right: 0.5rem; color: var(--slate-400);"></i> Kiểm kê doanh thu Năm
            </h3>
            <div class="table-container" style="border: var(--border-main); border-radius: 12px; overflow: hidden;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: var(--slate-50); text-align: left;">
                            <th style="padding: 1rem 1.5rem; font-size: 0.8125rem; font-weight: 700; color: var(--slate-500); text-transform: uppercase;">Năm</th>
                            <th style="padding: 1rem; font-size: 0.8125rem; font-weight: 700; color: var(--slate-500); text-transform: uppercase;">Tổng doanh thu</th>
                            <th style="padding: 1rem; font-size: 0.8125rem; font-weight: 700; color: var(--slate-500); text-transform: uppercase;">VAT (8%)</th>
                            <th style="padding: 1rem 1.5rem; font-size: 0.8125rem; font-weight: 700; color: var(--slate-500); text-transform: uppercase;">Net</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($yearlyStats as $y): ?>
                        <tr style="border-top: var(--border-main);">
                            <td style="padding: 1rem 1.5rem; font-weight: 700; color: var(--slate-900);"><?= $y['year'] ?></td>
                            <td style="padding: 1rem; color: var(--slate-900); font-weight: 600;"><?= number_format($y['total']) ?> ₫</td>
                            <td style="padding: 1rem; color: #ef4444; font-weight: 500;"><?= number_format($y['total'] * 0.08) ?> ₫</td>
                            <td style="padding: 1rem 1.5rem; color: #10b981; font-weight: 700;"><?= number_format($y['total'] * 0.92) ?> ₫</td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Side Stats (Day/Week) -->
    <div style="display: flex; flex-direction: column; gap: 2rem;">
        <div class="card" style="padding: 1.5rem; box-shadow: var(--shadow-sm);">
            <h3 style="font-size: 1rem; font-weight: 700; margin-bottom: 1.5rem; color: var(--slate-900);">Doanh thu tuần (Tháng này)</h3>
            <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                <?php foreach ($weeklyStats as $w): ?>
                <div style="background: var(--slate-50); padding: 1.25rem; border-radius: 12px; display: flex; justify-content: space-between; align-items: center; border: var(--border-light);">
                    <span style="font-size: 0.8125rem; color: var(--slate-500); font-weight: 600;">Tuần <?= $w['week'] ?> của năm</span>
                    <span style="font-weight: 800; color: var(--slate-900);"><?= number_format($w['total']) ?> <small style="opacity: 0.4; font-weight: 500;">₫</small></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="card" style="padding: 1.5rem; box-shadow: var(--shadow-sm);">
            <h3 style="font-size: 1rem; font-weight: 700; margin-bottom: 1.5rem; color: var(--slate-900);">Dòng tiền hằng ngày</h3>
            <div class="daily-list" style="max-height: 400px; overflow-y: auto; padding-right: 0.5rem;">
                <?php foreach (array_reverse($dailyStats) as $d): ?>
                <div style="display: flex; justify-content: space-between; padding: 1rem 0; border-bottom: var(--border-main); font-size: 0.875rem;">
                    <span style="color: var(--slate-500); font-weight: 500;">Ngày <?= $d['day'] ?></span>
                    <span style="font-weight: 700; color: var(--slate-900);"><?= number_format($d['total']) ?> <small style="opacity: 0.4; font-weight: 500;">₫</small></span>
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
                    borderColor: '#0f172a',
                    backgroundColor: 'rgba(15, 23, 42, 0.05)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 3,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    pointBackgroundColor: '#0f172a',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2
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
                        backgroundColor: '#0f172a',
                        titleFont: { weight: '700', size: 14 },
                        padding: 12,
                        cornerRadius: 8
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(15, 23, 42, 0.03)' },
                        border: { display: false },
                        ticks: { 
                            color: '#94a3b8',
                            font: { weight: '600', size: 11 },
                            callback: value => value + 'M'
                        }
                    },
                    x: {
                        grid: { display: false },
                        border: { display: false },
                        ticks: { 
                            color: '#94a3b8',
                            font: { weight: '600', size: 11 }
                        }
                    }
                }
            }
        });
    });
</script>
