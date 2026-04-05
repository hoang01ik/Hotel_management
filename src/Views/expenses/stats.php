<div style="margin-bottom: 3rem;">
    <h1 style="font-size: 1.75rem; font-weight: 700; color: var(--slate-900); letter-spacing: -0.03em;">Phân tích chi tiêu</h1>
    <p style="color: var(--slate-500); font-size: 0.875rem; margin-top: 0.25rem;">Biểu đồ chi tiết về dòng tiền ra theo ngày và tháng trong năm <?= $currentYear ?>.</p>
</div>

<div class="stats-container" style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
    <!-- Daily Stats -->
    <div class="card" style="padding: 2rem; box-shadow: var(--shadow-sm);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h3 style="font-size: 1.125rem; font-weight: 700; color: var(--slate-900);"><i class="fas fa-calendar-day" style="margin-right: 0.75rem; color: var(--slate-900); opacity: 0.4;"></i> Chi tiêu theo ngày</h3>
            <span style="font-size: 0.8125rem; color: var(--slate-400); font-weight: 700; background: var(--slate-50); padding: 0.4rem 0.75rem; border-radius: 8px;">Tháng <?= $currentMonth ?></span>
        </div>
        
        <div class="chart-container" style="display: flex; flex-direction: column; gap: 1.5rem;">
            <?php 
            $maxDaily = 0;
            foreach ($dailyStats as $s) if ($s['total'] > $maxDaily) $maxDaily = $s['total'];
            if ($maxDaily == 0) $maxDaily = 1;
            ?>
            
            <?php if (empty($dailyStats)): ?>
                <div style="text-align: center; color: var(--slate-400); padding: 4rem 0; font-size: 0.875rem; font-weight: 500;">
                    Không có dữ liệu chi tiêu trong tháng này
                </div>
            <?php else: ?>
                <?php foreach ($dailyStats as $s): ?>
                <div class="stat-row">
                    <div style="display: flex; justify-content: space-between; font-size: 0.875rem; margin-bottom: 0.5rem; font-weight: 600;">
                        <span style="color: var(--slate-700);">Ngày <?= $s['day'] ?></span>
                        <span style="color: var(--slate-900);"><?= number_format($s['total']) ?> <small style="opacity: 0.5;">₫</small></span>
                    </div>
                    <div style="height: 10px; background: var(--slate-50); border-radius: 20px; overflow: hidden; border: 1px solid var(--slate-100);">
                        <div style="height: 100%; background: var(--slate-900); width: <?= ($s['total'] / $maxDaily * 100) ?>%; border-radius: 20px; transition: width 0.6s cubic-bezier(0.4, 0, 0.2, 1);"></div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Monthly Stats -->
    <div class="card" style="padding: 2rem; box-shadow: var(--shadow-sm);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h3 style="font-size: 1.125rem; font-weight: 700; color: var(--slate-900);"><i class="fas fa-calendar-alt" style="margin-right: 0.75rem; color: #10b981; opacity: 0.4;"></i> Chi tiêu theo tháng</h3>
            <span style="font-size: 0.8125rem; color: var(--slate-400); font-weight: 700; background: var(--slate-50); padding: 0.4rem 0.75rem; border-radius: 8px;">Năm <?= $currentYear ?></span>
        </div>

        <div class="chart-container" style="display: flex; flex-direction: column; gap: 1.5rem;">
            <?php 
            $maxMonthly = 0;
            foreach ($monthlyStats as $s) if ($s['total'] > $maxMonthly) $maxMonthly = $s['total'];
            if ($maxMonthly == 0) $maxMonthly = 1;
            ?>

            <?php if (empty($monthlyStats)): ?>
                <div style="text-align: center; color: var(--slate-400); padding: 4rem 0; font-size: 0.875rem; font-weight: 500;">
                    Không có dữ liệu chi tiêu trong năm này
                </div>
            <?php else: ?>
                <?php foreach ($monthlyStats as $s): ?>
                <div class="stat-row">
                    <div style="display: flex; justify-content: space-between; font-size: 0.875rem; margin-bottom: 0.5rem; font-weight: 600;">
                        <span style="color: var(--slate-700);">Tháng <?= $s['month'] ?></span>
                        <span style="color: var(--slate-900); font-weight: 800;"><?= number_format($s['total']) ?> <small style="opacity: 0.5;">₫</small></span>
                    </div>
                    <div style="height: 10px; background: var(--slate-50); border-radius: 20px; overflow: hidden; border: 1px solid var(--slate-100);">
                        <div style="height: 100%; background: #10b981; width: <?= ($s['total'] / $maxMonthly * 100) ?>%; border-radius: 20px; transition: width 0.6s cubic-bezier(0.4, 0, 0.2, 1);"></div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<div style="margin-top: 3rem; display: flex; justify-content: flex-end;">
    <button onclick="location.href='index.php?controller=expense'" style="padding: 0.75rem 2rem; border: var(--border-main); border-radius: 10px; background: #fff; font-size: 0.875rem; font-weight: 700; color: var(--slate-600); cursor: pointer; display: flex; align-items: center; gap: 0.75rem; transition: 0.2s; box-shadow: var(--shadow-sm); hover: color: var(--slate-900);">
        <i class="fas fa-arrow-left" style="font-size: 0.75rem;"></i> QUAY LẠI DANH SÁCH
    </button>
</div>
