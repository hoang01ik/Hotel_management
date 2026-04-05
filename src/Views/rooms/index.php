<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 3rem;">
    <div style="display: flex; gap: 1rem;">
        <div class="glass" style="padding: 0.6rem 1.5rem; cursor: pointer; color: #fff; background: rgba(99, 102, 241, 0.15); border-color: var(--primary);">Tất cả</div>
        <div class="glass" style="padding: 0.6rem 1.5rem; cursor: pointer; color: var(--text-muted);">Phòng đơn</div>
        <div class="glass" style="padding: 0.6rem 1.5rem; cursor: pointer; color: var(--text-muted);">Phòng đôi</div>
        <div class="glass" style="padding: 0.6rem 1.5rem; cursor: pointer; color: var(--text-muted);">VIP Suite</div>
    </div>
    <button class="btn-premium">
        <i class="fas fa-plus"></i> Thêm phòng mới
    </button>
</div>

<!-- Sơ đồ phòng layout -->
<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 2rem;">
    <?php foreach ($rooms as $room): ?>
    <?php 
        $statusColor = match($room->status) {
            'Vacant' => '#10b981',
            'Occupied' => '#ef4444',
            'Cleaning' => '#f59e0b',
            'Stayover' => '#6366f1',
            default => '#94a3b8'
        };
        $statusTextClass = match($room->status) {
            'Vacant' => 'badge-success',
            'Occupied' => 'badge-danger',
            'Cleaning' => 'badge-warning',
            'Stayover' => 'badge-info',
            default => ''
        };
    ?>
    <div class="glass card" style="padding: 2rem; position: relative; display: flex; flex-direction: column; gap: 1rem;">
        <!-- Status indicator bar -->
        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 5px; background: <?= $statusColor ?>; border-radius: 1.25rem 1.25rem 0 0;"></div>
        
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div style="display: flex; flex-direction: column;">
                <span style="font-size: 1.5rem; font-weight: 800; font-family: 'Outfit', sans-serif; letter-spacing: -1px;">ROM <?= $room->name ?></span>
                <span style="color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase; font-weight: 600; letter-spacing: 1px;"><?= $room->type ?></span>
            </div>
            <span class="badge <?= $statusTextClass ?>"><?= $room->status ?></span>
        </div>

        <div style="background: rgba(255, 255, 255, 0.03); padding: 1rem; border-radius: 1rem; border: 1px solid var(--glass-border);">
             <div style="color: var(--text-muted); font-size: 0.8rem; display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                <i class="fas fa-bolt" style="color: var(--warning);"></i> 
                <span>Điện: <b style="color: #fff;"><?= number_format($room->electricity_price) ?> ₫</b> / kWh</span>
             </div>
             <!-- Utilities -->
             <div style="display: flex; flex-wrap: wrap; gap: 0.4rem;">
                <?php foreach ($room->utilities as $utility): ?>
                <span style="font-size: 9px; padding: 0.2rem 0.5rem; background: rgba(34, 211, 238, 0.05); color: var(--accent); border: 1px solid rgba(34, 211, 238, 0.1); border-radius: 4px; text-transform: uppercase; font-weight: 600;"><?= $utility ?></span>
                <?php endforeach; ?>
             </div>
        </div>

        <div style="display: flex; align-items: baseline; gap: 0.25rem; margin-top: 0.5rem;">
            <span style="font-size: 1.5rem; font-weight: 700; color: var(--accent);"><?= $room->price ?></span>
            <span style="font-size: 0.75rem; color: var(--text-muted);">/ đêm</span>
        </div>

        <div style="display: flex; gap: 0.75rem; margin-top: 1rem;">
            <button class="glass" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border: none; cursor: pointer; color: var(--text-muted);"><i class="fas fa-eye"></i></button>
            <button class="glass" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border: none; cursor: pointer; color: var(--text-muted);"><i class="fas fa-ellipsis-v"></i></button>
            <?php if($room->status == 'Vacant'): ?>
            <button class="btn-premium" onclick="location.href='index.php?controller=booking&action=create&room_id=<?= $room->id ?>'" style="flex: 1; justify-content: center; font-size: 0.8rem; height: 40px;">ĐẶT NGAY</button>
            <?php elseif($room->status == 'Cleaning'): ?>
            <button class="btn-premium" onclick="location.href='index.php?controller=room&action=updateStatus&id=<?= $room->id ?>&status=Vacant'" style="flex: 1; justify-content: center; font-size: 0.8rem; height: 40px; background: var(--success);">XONG</button>
            <?php else: ?>
            <button class="glass" onclick="location.href='index.php?controller=booking&action=index'" style="flex: 1; justify-content: center; font-size: 0.8rem; height: 40px; color: var(--text-muted); border-color: rgba(255,255,255,0.05);">CHI TIẾT</button>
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
