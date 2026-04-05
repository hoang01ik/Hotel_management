<div class="glass" style="max-width: 600px; margin: 0 auto; padding: 2.5rem; border-radius: 8px; border: 1px solid var(--border-light);">
    <form action="/index.php?controller=room&action=store" method="POST">
        <div style="display: flex; flex-direction: column; gap: 1.5rem;">
            <div>
                <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; color: #94a3b8;">Tên phòng / Số phòng</label>
                <input type="text" name="name" required class="glass" style="width: 100%; padding: 0.75rem; background: #0f172a; border: 1px solid var(--border-light); border-radius: 4px; color: #fff;">
            </div>

            <div>
                <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; color: #94a3b8;">Loại phòng</label>
                <select name="type" class="glass" style="width: 100%; padding: 0.75rem; background: #0f172a; border: 1px solid var(--border-light); border-radius: 4px; color: #fff;">
                    <option value="Phòng Đơn">Phòng Đơn</option>
                    <option value="Phòng Đôi">Phòng Đôi</option>
                    <option value="Phòng VIP">Phòng VIP</option>
                    <option value="Phòng Gia Đình">Phòng Gia Đình</option>
                </select>
            </div>

            <div>
                <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; color: #94a3b8;">Giá đêm (VNĐ)</label>
                <input type="text" name="price" required class="glass" style="width: 100%; padding: 0.75rem; background: #0f172a; border: 1px solid var(--border-light); border-radius: 4px; color: #fff;">
            </div>

            <div>
                <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 1rem; color: #94a3b8;">Tiện ích phòng</label>
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 0.75rem;">
                    <?php foreach ($utilities as $u): ?>
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; color: #cbd5e1; font-size: 0.9rem;">
                        <input type="checkbox" name="utilities[]" value="<?= $u->name ?>" style="width: 16px; height: 16px; accent-color: var(--primary);">
                        <i class="fas <?= $u->icon ?>" style="font-size: 0.8rem; color: var(--primary);"></i>
                        <?= $u->name ?>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2.5rem; justify-content: flex-end;">
            <button type="button" onclick="history.back()" class="glass" style="padding: 0.6rem 1.5rem; border-radius: 4px; cursor: pointer; color: #94a3b8; border: 1px solid var(--border-light); background: transparent;">HỦY</button>
            <button type="submit" class="btn-premium" style="padding: 0.6rem 2.5rem; background: var(--primary); border: none; border-radius: 4px; color: #fff;">TẠO PHÒNG</button>
        </div>
    </form>
</div>
