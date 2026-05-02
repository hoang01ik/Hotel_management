<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2.5rem; gap: 2rem; flex-wrap: wrap;">
    <div>
        <h1 style="font-size: 1.75rem; font-weight: 700; color: var(--slate-900); letter-spacing: -0.03em;">Báo cáo tài chính</h1>
        <p style="color: var(--slate-500); font-size: 0.875rem; margin-top: 0.25rem;">Theo dõi doanh thu, chi phí và lợi nhuận thực tế theo tháng <?= $currentMonth ?>.</p>
    </div>
    
    <div style="display: flex; gap: 1rem;">
        <a href="/Finance/payroll" class="btn-secondary" style="padding: 0.75rem 1.25rem; border-radius: 10px; display: flex; align-items: center; gap: 0.625rem; font-weight: 600; text-decoration: none;">
            <i class="fas fa-hand-holding-usd"></i> Tính lương
        </a>
        <a href="/index.php?controller=finance&action=export" class="btn-secondary" style="padding: 0.75rem 1.25rem; border-radius: 10px; display: flex; align-items: center; gap: 0.625rem; font-weight: 600; text-decoration: none;">
            <i class="fas fa-download"></i> Xuất báo cáo
        </a>
        <a href="/index.php?controller=expense&action=create" class="btn-premium" style="padding: 0.75rem 1.5rem; border-radius: 10px; text-decoration: none; display: flex; align-items: center; gap: 0.625rem;">
            <i class="fas fa-plus-circle"></i> Ghi nhận Thu/Chi
        </a>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.5rem; margin-bottom: 2.5rem;">
    <!-- Revenue Card -->
    <div class="card" style="padding: 1.75rem; border-left: 5px solid #10b981; transition: 0.3s; cursor: default;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
            <div style="width: 48px; height: 48px; border-radius: 12px; background: #ecfdf5; color: #10b981; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;">
                <i class="fas fa-chart-line"></i>
            </div>
            <span style="font-size: 0.75rem; font-weight: 700; color: #10b981; background: #ecfdf5; padding: 0.25rem 0.625rem; border-radius: 20px;">Doanh thu</span>
        </div>
        <h3 style="font-size: 0.875rem; color: var(--slate-500); font-weight: 600; margin-bottom: 0.5rem;">Tổng Thu Nhập</h3>
        <div style="font-size: 1.5rem; font-weight: 800; color: var(--slate-900);"><?= number_format($totalIncome, 0, ',', '.') ?> <small style="font-size: 0.875rem; font-weight: 600;">đ</small></div>
        <p style="font-size: 0.75rem; color: var(--slate-400); margin-top: 0.75rem; font-weight: 500;">Phòng: <?= number_format($revenue, 0, ',', '.') ?> đ | Khác: <?= number_format($manualIncome, 0, ',', '.') ?> đ</p>
    </div>

    <!-- Expense Card -->
    <div class="card" style="padding: 1.75rem; border-left: 5px solid #ef4444; transition: 0.3s;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
            <div style="width: 48px; height: 48px; border-radius: 12px; background: #fef2f2; color: #ef4444; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;">
                <i class="fas fa-wallet"></i>
            </div>
             <span style="font-size: 0.75rem; font-weight: 700; color: #ef4444; background: #fef2f2; padding: 0.25rem 0.625rem; border-radius: 20px;">Chi phí</span>
        </div>
        <h3 style="font-size: 0.875rem; color: var(--slate-500); font-weight: 600; margin-bottom: 0.5rem;">Tổng Chi Phí</h3>
        <div style="font-size: 1.5rem; font-weight: 800; color: var(--slate-900);"><?= number_format($totalExpense, 0, ',', '.') ?> <small style="font-size: 0.875rem; font-weight: 600;">đ</small></div>
        <p style="font-size: 0.75rem; color: var(--slate-400); margin-top: 0.75rem; font-weight: 500;">Đã thanh toán cho <?= count(array_filter($expenses, fn($e) => $e->type === 'Expense')) ?> khoản mục</p>
    </div>

    <!-- Pending Payroll Card -->
    <div class="card" style="padding: 1.75rem; border-left: 5px solid #f59e0b; transition: 0.3s;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
            <div style="width: 48px; height: 48px; border-radius: 12px; background: #fffbeb; color: #f59e0b; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;">
                <i class="fas fa-user-clock"></i>
            </div>
             <span style="font-size: 0.75rem; font-weight: 700; color: #f59e0b; background: #fffbeb; padding: 0.25rem 0.625rem; border-radius: 20px;">Nợ lương</span>
        </div>
        <h3 style="font-size: 0.875rem; color: var(--slate-500); font-weight: 600; margin-bottom: 0.5rem;">Lương chưa trả</h3>
        <div style="font-size: 1.5rem; font-weight: 800; color: var(--slate-900);"><?= number_format($pendingPayroll, 0, ',', '.') ?> <small style="font-size: 0.875rem; font-weight: 600;">đ</small></div>
        <p style="font-size: 0.75rem; color: var(--slate-400); margin-top: 0.75rem; font-weight: 500;">Cần thanh toán cho nhân viên</p>
    </div>

    <!-- Profit Card -->
    <div class="card" style="padding: 1.75rem; border-left: 5px solid var(--primary); background: var(--slate-900); transition: 0.3s;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
            <div style="width: 48px; height: 48px; border-radius: 12px; background: rgba(255,255,255,0.1); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;">
                <i class="fas fa-piggy-bank"></i>
            </div>
            <span style="font-size: 0.75rem; font-weight: 700; color: var(--primary); background: rgba(79, 70, 229, 0.2); padding: 0.25rem 0.625rem; border-radius: 20px;">Lợi nhuận</span>
        </div>
        <h3 style="font-size: 0.875rem; color: var(--slate-400); font-weight: 600; margin-bottom: 0.5rem;">Lợi Nhuận Ròng</h3>
        <div style="font-size: 1.5rem; font-weight: 800; color: #fff;"><?= number_format($balance, 0, ',', '.') ?> <small style="font-size: 0.875rem; font-weight: 600;">đ</small></div>
        <div style="height: 4px; width: 100%; background: rgba(255,255,255,0.1); border-radius: 2px; margin-top: 1rem; overflow: hidden;">
            <div style="height: 100%; width: <?= $totalIncome > 0 ? max(0, min(100, ($balance / $totalIncome) * 100)) : 0 ?>%; background: var(--primary);"></div>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem;">
    <!-- Recent Transactions -->
    <div class="card" style="padding: 0;">
        <div style="padding: 1.5rem 2rem; border-bottom: var(--border-main); display: flex; justify-content: space-between; align-items: center;">
            <h3 style="font-size: 1.125rem; font-weight: 700; color: var(--slate-900); margin: 0;">Giao dịch gần đây</h3>
            <a href="/index.php?controller=expense" style="font-size: 0.8125rem; font-weight: 700; color: var(--primary); text-decoration: none;">Xem tất cả</a>
        </div>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th style="padding-left: 2rem;">Ngày</th>
                        <th>Nội dung</th>
                        <th>Phân loại</th>
                        <th style="text-align: right; padding-right: 2rem;">Số tiền</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($expenses)): ?>
                    <tr>
                        <td colspan="4" style="text-align: center; color: var(--slate-400); padding: 4rem 0;">Không có giao dịch nào trong tháng này.</td>
                    </tr>
                    <?php endif; ?>
                    <?php foreach (array_slice($expenses, 0, 8) as $e): ?>
                    <tr>
                        <td style="padding-left: 2rem; font-size: 0.8125rem; font-weight: 600; color: var(--slate-500);"><?= date('d/m/Y', strtotime($e->date)) ?></td>
                        <td>
                            <div style="font-weight: 700; color: var(--slate-900); font-size: 0.875rem;"><?= $e->description ?></div>
                        </td>
                        <td>
                             <span class="badge" style="background: var(--slate-100); color: var(--slate-600); font-size: 0.65rem; border: none;"><?= $e->category ?></span>
                        </td>
                        <td style="text-align: right; padding-right: 2rem;">
                            <span style="font-weight: 800; color: <?= $e->type === 'Income' ? '#10b981' : '#ef4444' ?>;">
                                <?= $e->type === 'Income' ? '+' : '-' ?> <?= number_format($e->amount, 0, ',', '.') ?> đ
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Allocation Chart -->
    <div class="card" style="padding: 2rem;">
        <h3 style="font-size: 1.125rem; font-weight: 700; color: var(--slate-900); margin-bottom: 1.5rem;">Cơ cấu chi phí</h3>
        
        <?php if ($totalExpense > 0): ?>
        <div style="display: flex; flex-direction: column; align-items: center; gap: 2rem;">
            <div style="width: 180px; height: 180px; border-radius: 50%; background: conic-gradient(
                <?php 
                $colors = ['var(--primary)', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#06b6d4'];
                $currentPercent = 0;
                $i = 0;
                foreach ($categoryStats as $cat => $amount) {
                    $percent = ($amount / $totalExpense) * 100;
                    $color = $colors[$i % count($colors)];
                    echo "$color " . $currentPercent . "% " . ($currentPercent + $percent) . "%, ";
                    $currentPercent += $percent;
                    $i++;
                }
                ?>
                #f1f5f9 <?= $currentPercent ?>% 100%
            ); display: flex; align-items: center; justify-content: center; position: relative;">
                <div style="width: 120px; height: 120px; background: #fff; border-radius: 50%; display: flex; flex-direction: column; align-items: center; justify-content: center; box-shadow: inset 0 2px 4px rgba(0,0,0,0.05);">
                    <span style="font-size: 0.75rem; color: var(--slate-400); font-weight: 700; text-transform: uppercase;">Chi phí</span>
                    <span style="font-size: 1.25rem; font-weight: 800; color: var(--slate-900);">100%</span>
                </div>
            </div>

            <div style="width: 100%; display: flex; flex-direction: column; gap: 0.875rem;">
                <?php $i = 0; foreach ($categoryStats as $cat => $amount): 
                    $percent = ($amount / $totalExpense) * 100;
                    $color = $colors[$i % count($colors)];
                ?>
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                        <div style="width: 12px; height: 12px; border-radius: 3px; background: <?= $color ?>;"></div>
                        <span style="font-size: 0.8125rem; color: var(--slate-600); font-weight: 600;"><?= $cat ?></span>
                    </div>
                    <span style="font-weight: 700; color: var(--slate-900); font-size: 0.8125rem;"><?= round($percent, 1) ?>%</span>
                </div>
                <?php $i++; endforeach; ?>
            </div>
        </div>
        <?php else: ?>
        <div style="text-align: center; padding: 4rem 0;">
            <div style="width: 64px; height: 64px; background: var(--slate-50); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; color: var(--slate-300);">
                <i class="fas fa-chart-pie fa-2x"></i>
            </div>
            <p style="color: var(--slate-400); font-size: 0.875rem;">Chưa có dữ liệu chi phí.</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<style>
.card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-lg);
}
</style>
