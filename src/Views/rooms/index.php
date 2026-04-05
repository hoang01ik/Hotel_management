<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <div style="display: flex; gap: 0.5rem;">
        <button class="nav-link active" style="padding: 0.5rem 1rem; border: none; border-radius: 4px;">Tất cả</button>
        <button class="nav-link" style="padding: 0.5rem 1rem; border: none; border-radius: 4px;">Phòng đơn</button>
        <button class="nav-link" style="padding: 0.5rem 1rem; border: none; border-radius: 4px;">Phòng đôi</button>
        <button class="nav-link" style="padding: 0.5rem 1rem; border: none; border-radius: 4px;">VIP Suite</button>
    </div>
    <button class="btn-premium" style="background: var(--primary); border: none; border-radius: 4px; padding: 0.6rem 1.25rem;">
        <i class="fas fa-plus"></i> Thêm phòng mới
    </button>
</div>

<!-- Sơ đồ phòng layout -->
<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 1.5rem;">
    <?php foreach ($rooms as $room): ?>
    <?php 
        $statusColor = match($room->status) {
            'Vacant' => 'var(--success)',
            'Occupied' => 'var(--danger)',
            'Cleaning' => 'var(--warning)',
            'Stayover' => 'var(--primary)',
            default => 'var(--text-muted)'
        };
        $statusBadgeClass = match($room->status) {
            'Vacant' => 'badge-success',
            'Occupied' => 'badge-danger',
            'Cleaning' => 'badge-warning',
            'Stayover' => 'badge-info',
            default => ''
        };
    ?>
    <div class="glass" style="padding: 1.5rem; display: flex; flex-direction: column; gap: 1rem; position: relative; border-left: 4px solid <?= $statusColor ?>;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div style="display: flex; flex-direction: column;">
                <span style="font-size: 1.25rem; font-weight: 700; color: #fff;">Phòng <?= $room->name ?></span>
                <span style="color: var(--text-muted); font-size: 0.75rem; font-weight: 500; text-transform: uppercase;"><?= $room->type ?></span>
            </div>
            <span class="badge <?= $statusBadgeClass ?>" style="font-size: 0.6rem; padding: 0.2rem 0.6rem;"><?= $room->status ?></span>
        </div>

        <div style="padding-top: 0.5rem; border-top: 1px solid var(--border-light);">
             <div style="color: var(--text-muted); font-size: 0.8rem; display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.75rem;">
                <i class="fas fa-bolt" style="color: var(--warning); font-size: 0.7rem;"></i> 
                <span>Điện: <b style="color: #fff;"><?= number_format($room->electricity_price) ?> ₫</b></span>
             </div>
             <!-- Utilities -->
             <div style="display: flex; flex-wrap: wrap; gap: 0.25rem;">
                <?php foreach ($room->utilities as $utility): ?>
                <span style="font-size: 10px; padding: 0.1rem 0.4rem; background: #334155; color: #cbd5e1; border-radius: 2px;"><?= $utility ?></span>
                <?php endforeach; ?>
             </div>
        </div>

        <div style="display: flex; align-items: baseline; gap: 0.25rem; margin-top: 0.25rem;">
            <span style="font-size: 1.15rem; font-weight: 700; color: #fff;"><?= $room->price ?></span>
            <span style="font-size: 0.75rem; color: var(--text-muted);">/ Đêm</span>
        </div>

        <div style="display: flex; gap: 0.5rem; margin-top: 0.5rem;">
            <?php if($room->status == 'Vacant'): ?>
            <button class="btn-premium" onclick="location.href='index.php?controller=booking&action=create&room_id=<?= $room->id ?>'" style="flex: 1; justify-content: center; font-size: 0.8rem; height: 38px; background: var(--primary); border-radius: 4px;">ĐẶT PHÒNG</button>
            <?php elseif($room->status == 'Cleaning'): ?>
            <button class="btn-premium" onclick="location.href='index.php?controller=room&action=updateStatus&id=<?= $room->id ?>&status=Vacant'" style="flex: 1; justify-content: center; font-size: 0.8rem; height: 38px; background: var(--success); border-radius: 4px;">HOÀN TẤT</button>
            <?php else: ?>
            <button class="glass" onclick="location.href='index.php?controller=booking&action=index'" style="flex: 1; justify-content: center; font-size: 0.8rem; height: 38px; color: #cbd5e1; border-color: var(--border-light); border-radius: 4px; background: transparent;">CHI TIẾT</button>
            <?php endif; ?>
            <button class="glass" style="width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; border: 1px solid var(--border-light); cursor: pointer; color: var(--text-muted); border-radius: 4px; background: transparent;"><i class="fas fa-ellipsis-v"></i></button>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<style>
.glass:hover {
    border-color: var(--primary) !important;
}
</style>
