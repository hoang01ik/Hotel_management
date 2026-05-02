<div style="max-width: 700px; margin: 0 auto;">
    <div style="margin-bottom: 2.5rem; text-align: center;">
        <h1 style="font-size: 1.75rem; font-weight: 700; color: var(--slate-900); letter-spacing: -0.04em;">Cấu hình phòng #<?= $room->name ?></h1>
        <p style="color: var(--slate-500); font-size: 0.8125rem; font-weight: 600; margin-top: 0.35rem; text-transform: uppercase; letter-spacing: 0.05em;">Chỉnh sửa thông tin cơ bản và tiện ích</p>
    </div>

    <div class="card" style="padding: 3rem; box-shadow: var(--shadow-lg);">
        <form action="/index.php?controller=room&action=update" method="POST">
            <input type="hidden" name="id" value="<?= $room->id ?>">
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 2.5rem;">
                <div style="grid-column: span 2;">
                    <label style="display: block; font-weight: 700; font-size: 0.75rem; color: var(--slate-400); text-transform: uppercase; margin-bottom: 0.75rem; letter-spacing: 0.05em;">Tên hiển thị / Số hiệu</label>
                    <input type="text" name="name" value="<?= $room->name ?>" required placeholder="Ví dụ: 101, Deluxe 01" style="font-size: 1rem; font-weight: 700; height: 52px; border-radius: 12px; width: 100%; padding: 0 1rem; border: var(--border-main);">
                </div>

                <div>
                    <label style="display: block; font-weight: 700; font-size: 0.75rem; color: var(--slate-400); text-transform: uppercase; margin-bottom: 0.75rem; letter-spacing: 0.05em;">Phân loại phòng</label>
                    <select name="type" style="height: 52px; font-weight: 600; border-radius: 12px; cursor: pointer; width: 100%; padding: 0 1rem; border: var(--border-main);">
                        <option value="Phòng đơn" <?= $room->type == 'Phòng đơn' ? 'selected' : '' ?>>Phòng đơn (Standard)</option>
                        <option value="Phòng đôi" <?= $room->type == 'Phòng đôi' ? 'selected' : '' ?>>Phòng đôi (Twin/Double)</option>
                        <option value="VIP Suite" <?= $room->type == 'VIP Suite' ? 'selected' : '' ?>>VIP Suite (Executive)</option>
                    </select>
                </div>

                <div>
                    <label style="display: block; font-weight: 700; font-size: 0.75rem; color: var(--slate-400); text-transform: uppercase; margin-bottom: 0.75rem; letter-spacing: 0.05em;">Giá thuê (VNĐ / Đêm)</label>
                    <input type="text" name="price" value="<?= $room->price ?>" required placeholder="750.000" style="height: 52px; font-weight: 700; font-size: 1rem; color: var(--primary); border-radius: 12px; width: 100%; padding: 0 1rem; border: var(--border-main);">
                </div>

                <div>
                    <label style="display: block; font-weight: 700; font-size: 0.75rem; color: var(--slate-400); text-transform: uppercase; margin-bottom: 0.75rem; letter-spacing: 0.05em;">Tầng</label>
                    <input type="number" name="floor" value="<?= $room->floor ?>" min="1" required style="height: 52px; font-weight: 700; border-radius: 12px; width: 100%; padding: 0 1rem; border: var(--border-main);">
                </div>

                <div>
                    <label style="display: block; font-weight: 700; font-size: 0.75rem; color: var(--slate-400); text-transform: uppercase; margin-bottom: 0.75rem; letter-spacing: 0.05em;">Sức chứa (Người)</label>
                    <input type="number" name="capacity" value="<?= $room->capacity ?>" min="1" required style="height: 52px; font-weight: 700; border-radius: 12px; width: 100%; padding: 0 1rem; border: var(--border-main);">
                </div>

                <div>
                    <label style="display: block; font-weight: 700; font-size: 0.75rem; color: var(--slate-400); text-transform: uppercase; margin-bottom: 0.75rem; letter-spacing: 0.05em;">Diện tích (m²)</label>
                    <input type="number" step="0.1" name="area" value="<?= $room->area ?>" placeholder="25.5" style="height: 52px; font-weight: 700; border-radius: 12px; width: 100%; padding: 0 1rem; border: var(--border-main);">
                </div>

                <div>
                    <label style="display: block; font-weight: 700; font-size: 0.75rem; color: var(--slate-400); text-transform: uppercase; margin-bottom: 0.75rem; letter-spacing: 0.05em;">URL Ảnh minh họa</label>
                    <input type="text" name="image_url" value="<?= $room->image_url ?>" placeholder="https://..." style="height: 52px; font-weight: 600; border-radius: 12px; width: 100%; padding: 0 1rem; border: var(--border-main);">
                </div>

                <div style="grid-column: span 2;">
                    <label style="display: block; font-weight: 700; font-size: 0.75rem; color: var(--slate-400); text-transform: uppercase; margin-bottom: 0.75rem; letter-spacing: 0.05em;">Mô tả ngắn</label>
                    <textarea name="description" placeholder="Nhập mô tả chi tiết về phòng..." style="width: 100%; min-height: 100px; padding: 1rem; border: var(--border-main); border-radius: 12px; font-family: inherit; font-size: 0.875rem;"><?= htmlspecialchars($room->description ?? '') ?></textarea>
                </div>
            </div>

            <div style="margin-bottom: 3rem;">
                <label style="display: block; font-weight: 700; font-size: 0.75rem; color: var(--slate-400); text-transform: uppercase; border-bottom: var(--border-light); padding-bottom: 0.75rem; margin-bottom: 1.5rem; letter-spacing: 0.05em;">Danh bạ Tiện ích & Trang thiết bị</label>
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;">
                    <?php foreach ($utilities as $u): ?>
                    <label style="display: flex; align-items: center; gap: 0.875rem; cursor: pointer; padding: 1rem; border: var(--border-main); border-radius: 12px; transition: 0.2s;" onmouseover="this.style.background='var(--slate-50)'" onmouseout="this.style.background='transparent'">
                        <input type="checkbox" name="utilities[]" value="<?= $u->name ?>" 
                               <?= in_array($u->name, $room->utilities) ? 'checked' : '' ?>
                               style="width: 18px; height: 18px; accent-color: var(--primary);">
                        <div style="display: flex; align-items: center; gap: 0.5rem; font-weight: 600; color: var(--slate-700); font-size: 0.875rem;">
                            <i class="fas <?= $u->icon ?>" style="font-size: 0.8125rem; color: var(--slate-400);"></i>
                            <?= $u->name ?>
                        </div>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div style="display: flex; gap: 1rem; padding-top: 2rem; border-top: var(--border-light);">
                <button type="button" onclick="history.back()" style="flex: 1; height: 52px; border-radius: 12px; border: var(--border-main); background: #fff; font-weight: 700; color: var(--slate-400); cursor: pointer; transition: 0.2s;">HỦY BỎ</button>
                <button type="submit" class="btn-premium" style="flex: 2; height: 52px; border-radius: 12px; font-weight: 700; letter-spacing: 0.05em;">CẬP NHẬT CẤU HÌNH</button>
            </div>
        </form>
    </div>
</div>
