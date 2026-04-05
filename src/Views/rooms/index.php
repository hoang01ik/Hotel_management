<div style="display: flex; flex-direction: column; gap: 1rem; margin-bottom: 2rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
            <a href="index.php?controller=room" class="btn-filter <?= !isset($_GET['type']) && !isset($_GET['status']) ? 'active' : '' ?>">Tất cả</a>
            <a href="index.php?controller=room&type=Phòng đơn" class="btn-filter <?= ($_GET['type'] ?? '') == 'Phòng đơn' ? 'active' : '' ?>">Phòng đơn</a>
            <a href="index.php?controller=room&type=Phòng đôi" class="btn-filter <?= ($_GET['type'] ?? '') == 'Phòng đôi' ? 'active' : '' ?>">Phòng đôi</a>
            <a href="index.php?controller=room&type=VIP Suite" class="btn-filter <?= ($_GET['type'] ?? '') == 'VIP Suite' ? 'active' : '' ?>">VIP Suite</a>
            
            <div style="width: 1px; height: 24px; background: var(--border-light); margin: 0 0.5rem; align-self: center;"></div>
            
            <a href="index.php?controller=room&status=Vacant" class="btn-filter <?= ($_GET['status'] ?? '') == 'Vacant' ? 'active' : '' ?>" style="color: var(--success);">Đang trống</a>
            <a href="index.php?controller=room&status=Occupied" class="btn-filter <?= ($_GET['status'] ?? '') == 'Occupied' ? 'active' : '' ?>" style="color: var(--danger);">Đang ở</a>
        </div>
        
        <div style="display: flex; gap: 1rem; align-items: center;">
            <div class="glass" style="display: flex; align-items: center; padding: 0.25rem 0.75rem; gap: 0.5rem; border-radius: 0.5rem;">
                <i class="fas fa-search" style="color: var(--text-muted); font-size: 0.8rem;"></i>
                <input type="text" id="room_search" placeholder="Số phòng..." class="glass" style="border: none; padding: 0.4rem; font-size: 0.85rem; width: 150px; background: transparent;">
            </div>
            
            <button class="btn-premium" onclick="location.href='/index.php?controller=room&action=create'" style="background: var(--primary); border: none; border-radius: 0.5rem; padding: 0.6rem 1.25rem;">
                <i class="fas fa-plus"></i> Thêm phòng mới
            </button>
        </div>
    </div>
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
    <div class="glass room-card" style="padding: 1.5rem; display: flex; flex-direction: column; gap: 1rem; position: relative; border-left: 4px solid <?= $statusColor ?>;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div style="display: flex; flex-direction: column;">
                <span class="room-name" style="font-size: 1.25rem; font-weight: 700; color: var(--text-primary);">Phòng <?= $room->name ?></span>
                <span style="color: var(--text-muted); font-size: 0.75rem; font-weight: 500; text-transform: uppercase;"><?= $room->type ?></span>
            </div>
            <span class="badge <?= $statusBadgeClass ?>" style="font-size: 0.6rem; padding: 0.2rem 0.6rem;"><?= $room->status ?></span>
        </div>

        <div style="padding-top: 0.5rem; border-top: 1px solid var(--border-light);">
             <!-- Utilities -->
             <div style="display: flex; flex-wrap: wrap; gap: 0.25rem;">
                <?php foreach ($room->utilities as $utility): ?>
                <span style="font-size: 10px; padding: 0.1rem 0.4rem; background: #f1f5f9; color: var(--text-muted); border-radius: 2px; border: 1px solid var(--border-light);"><?= $utility ?></span>
                <?php endforeach; ?>
             </div>
        </div>

        <div style="display: flex; align-items: baseline; gap: 0.25rem; margin-top: 0.25rem;">
            <span style="font-size: 1.15rem; font-weight: 700; color: var(--text-primary);"><?= $room->price ?></span>
            <span style="font-size: 0.75rem; color: var(--text-muted);">/ Đêm</span>
        </div>

        <div style="display: flex; gap: 0.5rem; margin-top: 0.5rem;">
            <?php if($room->status == 'Vacant'): ?>
            <button class="btn-premium" onclick="location.href='/index.php?controller=booking&action=create&room_id=<?= $room->id ?>'" style="flex: 1; justify-content: center; font-size: 0.8rem; height: 38px; background: var(--primary); border-radius: 4px;">ĐẶT PHÒNG</button>
            <?php elseif($room->status == 'Cleaning'): ?>
            <button class="btn-premium" onclick="location.href='/index.php?controller=room&action=updateStatus&id=<?= $room->id ?>&status=Vacant'" style="flex: 1; justify-content: center; font-size: 0.8rem; height: 38px; background: var(--success); border-radius: 4px;">HOÀN TẤT</button>
            <?php else: ?>
            <button class="glass" onclick="location.href='/index.php?controller=booking&action=index'" style="flex: 1; justify-content: center; font-size: 0.8rem; height: 38px; color: var(--text-muted); border-color: var(--border-light); border-radius: 4px; background: transparent;">CHI TIẾT</button>
            <?php endif; ?>
            <button class="glass" style="width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; border: 1px solid var(--border-light); cursor: pointer; color: var(--text-muted); border-radius: 4px; background: transparent;"><i class="fas fa-ellipsis-v"></i></button>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<script>
document.getElementById('room_search').addEventListener('input', function() {
    const val = this.value.toLowerCase();
    document.querySelectorAll('.room-card').forEach(card => {
        const roomName = card.querySelector('.room-name').innerText.toLowerCase();
        card.style.display = roomName.includes(val) ? 'flex' : 'none';
    });
});
</script>

<style>
.room-card:hover {
    border-color: var(--primary) !important;
}
.btn-filter {
    padding: 0.5rem 1rem;
    border-radius: 0.5rem;
    font-size: 0.85rem;
    font-weight: 600;
    color: var(--text-muted);
    text-decoration: none;
    transition: all 0.3s;
    background: rgba(255,255,255,0.5);
    border: 1px solid var(--border-light);
}
.btn-filter.active {
    background: var(--primary);
    color: white !important;
    border-color: var(--primary);
}
</style>
