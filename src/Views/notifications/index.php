<div class="card">
    <div class="card-header">
        <h2 style="font-size: 1.1rem; font-weight: 700;">Trung tâm thông báo</h2>
        <a href="/Notification/markAllRead" class="btn-secondary" style="font-size: 0.7rem;">Đánh dấu tất cả đã đọc</a>
    </div>
    <div class="table-container">
        <table style="width: 100%; border-collapse: collapse;">
            <tbody>
                <?php if (empty($notifications)): ?>
                    <tr>
                        <td colspan="3" style="text-align: center; padding: 3rem; color: var(--slate-400);">Không có thông báo nào.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($notifications as $noti): ?>
                        <tr style="<?= $noti->is_read ? 'opacity: 0.6;' : 'background: rgba(49, 46, 129, 0.02); font-weight: 600;' ?>">
                            <td style="width: 50px; text-align: center;">
                                <?php if ($noti->type === 'danger'): ?>
                                    <i class="fas fa-exclamation-circle" style="color: var(--danger);"></i>
                                <?php elseif ($noti->type === 'warning'): ?>
                                    <i class="fas fa-exclamation-triangle" style="color: var(--warning);"></i>
                                <?php elseif ($noti->type === 'success'): ?>
                                    <i class="fas fa-check-circle" style="color: var(--success);"></i>
                                <?php else: ?>
                                    <i class="fas fa-info-circle" style="color: var(--info);"></i>
                                <?php endif; ?>
                            </td>
                            <td style="padding: 1.25rem;">
                                <div style="font-size: 0.875rem; color: var(--slate-900);"><?= htmlspecialchars($noti->title) ?></div>
                                <div style="font-size: 0.75rem; color: var(--slate-500); margin-top: 0.25rem;"><?= htmlspecialchars($noti->message) ?></div>
                                <div style="font-size: 0.65rem; color: var(--slate-400); margin-top: 0.5rem;">
                                    <i class="far fa-clock"></i> <?= $noti->created_at ?>
                                </div>
                            </td>
                            <td style="text-align: right; padding-right: 1.75rem;">
                                <?php if (!$noti->is_read): ?>
                                    <a href="/Notification/markRead/<?= $noti->id ?>" class="btn-secondary" style="padding: 0.25rem 0.5rem; font-size: 0.65rem;">Đọc</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
