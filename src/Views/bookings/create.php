<div class="glass" style="max-width: 800px; margin: 0 auto; padding: 3rem; border-radius: 2rem;">
    <form action="/index.php?controller=booking&action=store" method="POST">
        <input type="hidden" name="room_id" value="<?= $room->id ?>">
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <!-- Room Info -->
            <div class="glass" style="padding: 1.5rem; background: rgba(255,255,255,0.03);">
                <h3 style="font-size: 0.9rem; color: var(--text-muted); text-transform: uppercase; margin-bottom: 1rem;">Thông tin phòng</h3>
                <div style="font-size: 1.5rem; font-weight: 800; color: var(--primary);">ROM <?= $room->name ?></div>
                <div style="color: var(--text-muted);"><?= $room->type ?></div>
                <div style="margin-top: 1rem; font-weight: 700; color: var(--accent);"><?= $room->price ?> / đêm</div>
            </div>

            <!-- Selection -->
            <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.9rem;">Chọn khách hàng</label>
                    <select name="guest_id" required class="glass" style="width: 100%; padding: 0.75rem; background: #0f172a; border-radius: 0.75rem; color: #fff; border-color: var(--glass-border);">
                        <?php foreach ($guests as $guest): ?>
                            <option value="<?= $guest->id ?>"><?= $guest->name ?> (<?= $guest->phone ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.9rem;">Ngày nhận phòng</label>
                    <input type="date" name="check_in" value="<?= date('Y-m-d') ?>" required class="glass" style="width: 100%; padding: 0.75rem; background: #0f172a; border-radius: 0.75rem; color: #fff; border-color: var(--glass-border);">
                </div>

                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.9rem;">Ngày trả phòng (dự kiến)</label>
                    <input type="date" name="check_out" value="<?= date('Y-m-d', strtotime('+1 day')) ?>" required class="glass" style="width: 100%; padding: 0.75rem; background: #0f172a; border-radius: 0.75rem; color: #fff; border-color: var(--glass-border);">
                </div>
            </div>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 3rem; justify-content: flex-end;">
            <button type="button" onclick="history.back()" class="glass" style="padding: 0.75rem 2rem; border-radius: 1rem; cursor: pointer; color: var(--text-muted); border: none;">HỦY</button>
            <button type="submit" class="btn-premium" style="padding: 0.75rem 3rem;">XÁC NHẬN CHECK-IN</button>
        </div>
    </form>
</div>
