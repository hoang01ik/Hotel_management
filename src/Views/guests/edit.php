<div class="glass" style="max-width: 700px; margin: 0 auto; padding: 2.5rem; border-radius: 8px; border: 1px solid var(--border-light);">
    <form action="/index.php?controller=guest&action=update" method="POST">
        <input type="hidden" name="id" value="<?= $guest->id ?>">
        
        <div style="display: flex; flex-direction: column; gap: 1.5rem;">
            <div>
                <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; color: #94a3b8;">Họ và tên khách hàng</label>
                <input type="text" name="name" value="<?= $guest->name ?>" required class="glass" style="width: 100%; padding: 0.75rem; background: #0f172a; border: 1px solid var(--border-light); border-radius: 4px; color: #fff;">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div>
                    <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; color: #94a3b8;">Số điện thoại</label>
                    <input type="text" name="phone" value="<?= $guest->phone ?>" required class="glass" style="width: 100%; padding: 0.75rem; background: #0f172a; border: 1px solid var(--border-light); border-radius: 4px; color: #fff;">
                </div>
                <div>
                    <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; color: #94a3b8;">CCCD / Passport</label>
                    <input type="text" name="id_card" value="<?= $guest->id_card ?>" required class="glass" style="width: 100%; padding: 0.75rem; background: #0f172a; border: 1px solid var(--border-light); border-radius: 4px; color: #fff;">
                </div>
            </div>

            <div>
                <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; color: #94a3b8;">Email</label>
                <input type="email" name="email" value="<?= $guest->email ?>" class="glass" style="width: 100%; padding: 0.75rem; background: #0f172a; border: 1px solid var(--border-light); border-radius: 4px; color: #fff;">
            </div>

            <div>
                <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; color: #94a3b8;">Địa chỉ thường trú</label>
                <textarea name="address" rows="3" class="glass" style="width: 100%; padding: 0.75rem; background: #0f172a; border: 1px solid var(--border-light); border-radius: 4px; color: #fff;"><?= $guest->address ?></textarea>
            </div>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2.5rem; justify-content: flex-end;">
            <button type="button" onclick="history.back()" class="glass" style="padding: 0.6rem 1.5rem; border-radius: 4px; cursor: pointer; color: #94a3b8; border: 1px solid var(--border-light); background: transparent;">HỦY</button>
            <button type="submit" class="btn-premium" style="padding: 0.6rem 2.5rem; background: var(--primary); border: none; border-radius: 4px; color: #fff;">LƯU THAY ĐỔI</button>
        </div>
    </form>
</div>
