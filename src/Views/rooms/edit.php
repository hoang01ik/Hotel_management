<div class="glass" style="max-width: 600px; margin: 0 auto; padding: 3rem; border-radius: 2rem;">
    <form action="/index.php?controller=room&action=update" method="POST">
        <input type="hidden" name="id" value="<?= $room->id ?>">
        
        <div style="display: flex; flex-direction: column; gap: 1.5rem;">
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Tên phòng / Số phòng</label>
                <input type="text" name="name" value="<?= $room->name ?>" required class="glass" style="width: 100%; padding: 0.75rem; background: #0f172a; border-radius: 0.75rem; color: #fff; border-color: var(--glass-border);">
            </div>

            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Loại phòng</label>
                <select name="type" class="glass" style="width: 100%; padding: 0.75rem; background: #0f172a; border-radius: 0.75rem; color: #fff; border-color: var(--glass-border);">
                    <option value="Phòng Đơn" <?= $room->type == 'Phòng Đơn' ? 'selected' : '' ?>>Phòng Đơn</option>
                    <option value="Phòng Đôi" <?= $room->type == 'Phòng Đôi' ? 'selected' : '' ?>>Phòng Đôi</option>
                    <option value="Phòng VIP" <?= $room->type == 'Phòng VIP' ? 'selected' : '' ?>>Phòng VIP</option>
                    <option value="Phòng Gia Đình" <?= $room->type == 'Phòng Gia Đình' ? 'selected' : '' ?>>Phòng Gia Đình</option>
                </select>
            </div>

            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Giá đêm (VNĐ)</label>
                <input type="text" name="price" value="<?= $room->price ?>" required class="glass" style="width: 100%; padding: 0.75rem; background: #0f172a; border-radius: 0.75rem; color: #fff; border-color: var(--glass-border);">
            </div>

            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 1rem;">Tiện ích phòng</label>
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 0.75rem;">
                    <?php foreach ($utilities as $u): ?>
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; color: #cbd5e1; font-size: 0.9rem;">
                        <input type="checkbox" name="utilities[]" value="<?= $u->name ?>" 
                               <?= in_array($u->name, $room->utilities) ? 'checked' : '' ?>
                               style="width: 16px; height: 16px; accent-color: var(--primary);">
                        <i class="fas <?= $u->icon ?>" style="font-size: 0.8rem; color: var(--primary);"></i>
                        <?= $u->name ?>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 3rem; justify-content: flex-end;">
            <button type="button" onclick="history.back()" class="glass" style="padding: 0.75rem 2rem; border-radius: 1rem; cursor: pointer; color: var(--text-muted); border: none;">HỦY</button>
            <button type="submit" class="btn-premium" style="padding: 0.75rem 3rem;">LƯU THAY ĐỔI</button>
        </div>
    </form>
</div>
