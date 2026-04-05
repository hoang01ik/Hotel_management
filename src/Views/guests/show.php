<div class="glass" style="max-width: 900px; margin: 0 auto; padding: 3rem; border-radius: 2rem;">
    <div style="display: flex; gap: 3rem;">
        <!-- Guest Profile Card -->
        <div class="glass" style="flex: 1; padding: 2rem; background: rgba(255,255,255,0.03); max-height: 400px; text-align: center;">
            <div style="width: 80px; height: 80px; border-radius: 50%; background: var(--primary); margin: 0 auto 1.5rem; display: flex; align-items: center; justify-content: center; font-size: 2rem; font-weight: 800; color: var(--text-primary);">
                <?= substr($guest->name, 0, 1) ?>
            </div>
            <h2 style="font-size: 1.5rem; margin-bottom: 0.5rem;"><?= $guest->name ?></h2>
            <div style="color: var(--text-muted); margin-bottom: 1.5rem; font-size: 0.9rem;">
                <i class="fas fa-id-card"></i> CCCD: <?= $guest->id_card ?>
            </div>
            <div style="display: flex; flex-direction: column; gap: 0.75rem; text-align: left;">
                <div style="font-size: 0.85rem;"><i class="fas fa-phone-alt" style="width: 20px; color: var(--accent);"></i> <?= $guest->phone ?></div>
                <div style="font-size: 0.85rem;"><i class="fas fa-envelope" style="width: 20px; color: var(--accent);"></i> <?= $guest->email ?></div>
                <div style="font-size: 0.85rem;"><i class="fas fa-map-marker-alt" style="width: 20px; color: var(--accent);"></i> <?= $guest->address ?></div>
            </div>
        </div>

        <!-- Preferences & History -->
        <div style="flex: 2; display: flex; flex-direction: column; gap: 2rem;">
             <div class="glass" style="padding: 1.5rem;">
                <h3 style="font-size: 0.9rem; color: var(--text-muted); text-transform: uppercase; margin-bottom: 1rem;">Ghi chú & Thói quen</h3>
                <div style="line-height: 1.6; font-size: 0.95rem;">
                    Ưu tiên: Phòng tầng cao, Không hút thuốc, Thích nước suối khoáng.
                </div>
             </div>

             <div class="glass" style="padding: 1.5rem;">
                <h3 style="font-size: 0.9rem; color: var(--text-muted); text-transform: uppercase; margin-bottom: 1rem;">Lịch sử lưu trú</h3>
                <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                    <div style="display: flex; justify-content: space-between; font-size: 0.85rem;">
                        <span>ROM 101 - 2026-04-05</span>
                        <span class="badge badge-success">Sẵn sàng</span>
                    </div>
                </div>
             </div>
        </div>
    </div>
</div>
