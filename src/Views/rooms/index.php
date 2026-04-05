<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <div style="display: flex; gap: 1rem;">
        <div class="glass" style="padding: 0.5rem 1rem; cursor: pointer; color: var(--text-primary);">Tất cả</div>
        <div class="glass" style="padding: 0.5rem 1rem; cursor: pointer; color: var(--text-muted);">Phòng đơn</div>
        <div class="glass" style="padding: 0.5rem 1rem; cursor: pointer; color: var(--text-muted);">Phòng đôi</div>
        <div class="glass" style="padding: 0.5rem 1rem; cursor: pointer; color: var(--text-muted);">VIP</div>
    </div>
    <button class="glass" style="padding: 0.75rem 1.5rem; background: var(--primary); color: #fff; border: none; border-radius: 0.75rem; font-weight: 600; cursor: pointer;">
        <i class="fas fa-plus"></i> Thêm phòng mới
    </button>
</div>

<!-- Sơ đồ phòng layout -->
<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1.5rem;">
    <?php foreach ($rooms as $room): ?>
    <?php 
        $statusColor = match($room->status) {
            'Vacant' => 'rgba(16, 185, 129, 0.2)',
            'Occupied' => 'rgba(239, 68, 68, 0.2)',
            'Cleaning' => 'rgba(245, 158, 11, 0.2)',
            'Stayover' => 'rgba(99, 102, 241, 0.2)',
            default => 'rgba(255, 255, 255, 0.05)'
        };
        $statusTextClass = match($room->status) {
            'Vacant' => 'badge-success',
            'Occupied' => 'badge-danger',
            'Cleaning' => 'badge-warning',
            'Stayover' => 'badge-success',
            default => ''
        };
    ?>
    <div class="glass card" style="padding: 1.5rem; border-top: 4px solid <?= $statusColor ?>; display: flex; flex-direction: column; gap: 0.75rem; transition: transform 0.2s ease;">
        <div style="display: flex; justify-content: space-between; align-items: start;">
            <span style="font-size: 1.25rem; font-weight: 700;"><?= $room->name ?></span>
            <span class="badge <?= $statusTextClass ?>"><?= $room->status ?></span>
        </div>
        <div style="color: var(--text-muted); font-size: 0.875rem; display: flex; flex-direction: column; gap: 0.25rem;">
            <span><i class="fas fa-info-circle"></i> <?= $room->type ?></span>
            <span><i class="fas fa-bolt" style="color: var(--warning);"></i> <?= number_format($room->electricity_price) ?> ₫ / kWh</span>
        </div>
        
        <!-- Utilities -->
        <div style="display: flex; flex-wrap: wrap; gap: 0.25rem; margin-top: 0.5rem;">
            <?php foreach ($room->utilities as $utility): ?>
            <span class="badge" style="font-size: 10px; background: rgba(34, 211, 238, 0.1); color: var(--accent); white-space: nowrap;"><?= $utility ?></span>
            <?php endforeach; ?>
        </div>

        <div style="font-weight: 600; font-size: 1rem; color: var(--accent); margin-top: auto; padding-top: 1rem;">
            <?= $room->price ?> <span style="font-size: 0.75rem; font-weight: normal; color: var(--text-muted);">/đêm</span>
        </div>
        <div style="display: flex; gap: 0.5rem; margin-top: 1rem;">
            <button class="glass" style="flex: 1; padding: 0.5rem; font-size: 0.75rem; border: none; cursor: pointer; color: var(--text-muted);"><i class="fas fa-eye"></i></button>
            <button class="glass" style="flex: 1; padding: 0.5rem; font-size: 0.75rem; border: none; cursor: pointer; color: var(--text-muted);"><i class="fas fa-edit"></i></button>
            <?php if($room->status == 'Vacant'): ?>
            <button class="glass" style="flex: 2; padding: 0.5rem; font-size: 0.75rem; border: none; cursor: pointer; background: var(--primary); color: #fff; font-weight: 600;">BOOK</button>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<style>
.card:hover {
    transform: translateY(-5px);
}
</style>
