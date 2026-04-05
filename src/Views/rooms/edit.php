<div class="glass" style="max-width: 600px; margin: 0 auto; padding: 3rem; border-radius: 2rem;">
    <form action="index.php?controller=room&action=update" method="POST">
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

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Giá đêm (VNĐ)</label>
                    <input type="text" name="price" value="<?= $room->price ?>" required class="glass" style="width: 100%; padding: 0.75rem; background: #0f172a; border-radius: 0.75rem; color: #fff; border-color: var(--glass-border);">
                </div>
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Giá điện (/kWh)</label>
                    <input type="number" step="0.01" name="electricity_price" value="<?= $room->electricity_price ?>" required class="glass" style="width: 100%; padding: 0.75rem; background: #0f172a; border-radius: 0.75rem; color: #fff; border-color: var(--glass-border);">
                </div>
            </div>

            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Tiện ích (phân cách dấu phẩy)</label>
                <input type="text" name="utilities" value="<?= implode(', ', $room->utilities) ?>" class="glass" style="width: 100%; padding: 0.75rem; background: #0f172a; border-radius: 0.75rem; color: #fff; border-color: var(--glass-border);">
            </div>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 3rem; justify-content: flex-end;">
            <button type="button" onclick="history.back()" class="glass" style="padding: 0.75rem 2rem; border-radius: 1rem; cursor: pointer; color: var(--text-muted); border: none;">HỦY</button>
            <button type="submit" class="btn-premium" style="padding: 0.75rem 3rem;">LƯU THAY ĐỔI</button>
        </div>
    </form>
</div>
