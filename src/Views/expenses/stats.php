<div class="stats-container" style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
    <!-- Daily Stats -->
    <div class="glass" style="padding: 2rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h3 style="font-size: 1.25rem;"><i class="fas fa-calendar-day" style="margin-right: 0.5rem; color: var(--primary);"></i> Chi tiêu theo ngày</h3>
            <span style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase;">Tháng <?= $currentMonth ?></span>
        </div>
        
        <div class="chart-container" style="display: flex; flex-direction: column; gap: 1rem;">
            <?php 
            $maxDaily = 0;
            foreach ($dailyStats as $s) if ($s['total'] > $maxDaily) $maxDaily = $s['total'];
            if ($maxDaily == 0) $maxDaily = 1;
            ?>
            
            <?php if (empty($dailyStats)): ?>
                <div style="text-align: center; color: var(--text-muted); padding: 2rem;">Không có dữ liệu chi tiêu trong tháng này</div>
            <?php else: ?>
                <?php foreach ($dailyStats as $s): ?>
                <div class="stat-row">
                    <div style="display: flex; justify-content: space-between; font-size: 0.85rem; margin-bottom: 0.25rem;">
                        <span>Ngày <?= $s['day'] ?></span>
                        <span style="font-weight: 700;"><?= number_format($s['total']) ?> ₫</span>
                    </div>
                    <div style="height: 10px; background: rgba(255,255,255,0.05); border-radius: 5px; overflow: hidden;">
                        <div style="height: 100%; background: var(--primary); width: <?= ($s['total'] / $maxDaily * 100) ?>%; border-radius: 5px; transition: width 1s ease-in-out;"></div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Monthly Stats -->
    <div class="glass" style="padding: 2rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h3 style="font-size: 1.25rem;"><i class="fas fa-calendar-alt" style="margin-right: 0.5rem; color: #10b981;"></i> Chi tiêu theo tháng</h3>
            <span style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase;">Năm <?= $currentYear ?></span>
        </div>

        <div class="chart-container" style="display: flex; flex-direction: column; gap: 1rem;">
            <?php 
            $maxMonthly = 0;
            foreach ($monthlyStats as $s) if ($s['total'] > $maxMonthly) $maxMonthly = $s['total'];
            if ($maxMonthly == 0) $maxMonthly = 1;
            ?>

            <?php if (empty($monthlyStats)): ?>
                <div style="text-align: center; color: var(--text-muted); padding: 2rem;">Không có dữ liệu chi tiêu trong năm này</div>
            <?php else: ?>
                <?php foreach ($monthlyStats as $s): ?>
                <div class="stat-row">
                    <div style="display: flex; justify-content: space-between; font-size: 0.85rem; margin-bottom: 0.25rem;">
                        <span>Tháng <?= $s['month'] ?></span>
                        <span style="font-weight: 700;"><?= number_format($s['total']) ?> ₫</span>
                    </div>
                    <div style="height: 10px; background: rgba(255,255,255,0.05); border-radius: 5px; overflow: hidden;">
                        <div style="height: 100%; background: #10b981; width: <?= ($s['total'] / $maxMonthly * 100) ?>%; border-radius: 5px; transition: width 1s ease-in-out;"></div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<div style="margin-top: 2rem; display: flex; justify-content: flex-end;">
    <button class="glass" onclick="location.href='index.php?controller=expense'" style="padding: 0.75rem 2rem;">
        <i class="fas fa-arrow-left" style="margin-right: 0.5rem;"></i> QUAY LẠI DANH SÁCH
    </button>
</div>
