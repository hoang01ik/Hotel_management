<div style="display: grid; grid-template-columns: 1fr 350px; gap: 2rem; align-items: start;">
    <div style="display: flex; flex-direction: column; gap: 2rem;">
        <!-- Room Main Info Card -->
        <div class="card" style="overflow: hidden;">
            <div style="height: 350px; position: relative;">
                <img src="<?= $room->image_url ?: 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?q=80&w=1200&auto=format&fit=crop' ?>" alt="Room Large" style="width: 100%; height: 100%; object-fit: cover;">
                <div style="position: absolute; bottom: 0; left: 0; right: 0; padding: 3rem 2rem 1.5rem; background: linear-gradient(to top, rgba(0,0,0,0.8), transparent); color: #fff;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-end;">
                        <div>
                            <h2 style="font-size: 2rem; font-weight: 800; letter-spacing: -0.03em;">Phòng <?= $room->name ?></h2>
                            <p style="opacity: 0.8; font-weight: 500; font-size: 1rem;"><?= $room->type ?> • Tầng <?= $room->floor ?></p>
                        </div>
                        <div style="text-align: right;">
                             <div style="font-size: 1.5rem; font-weight: 800;"><?= number_format((float)str_replace(',', '', $room->price), 0, ',', '.') ?> đ</div>
                            <p style="font-size: 0.75rem; font-weight: 700; opacity: 0.6; text-transform: uppercase;">MỖI ĐÊM</p>
                        </div>
                    </div>
                </div>
            </div>
            <div style="padding: 2rem;">
                <h3 style="font-size: 1.125rem; font-weight: 700; color: var(--slate-900); margin-bottom: 1rem;">Mô tả chi tiết</h3>
                <p style="color: var(--slate-600); line-height: 1.7; font-size: 0.9375rem; white-space: pre-line;">
                    <?= $room->description ?: "Phòng nghỉ sang trọng được thiết kế tinh tế với đầy đủ tiện nghi, mang lại không gian thư giãn tuyệt đối cho quý khách. View thoáng đãng, ánh sáng tự nhiên ngập tràn phòng." ?>
                </p>

                <div style="margin-top: 2.5rem;">
                    <h3 style="font-size: 1.125rem; font-weight: 700; color: var(--slate-900); margin-bottom: 1.25rem;">Tiện nghi phòng</h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 1rem;">
                        <?php 
                        $icons = [
                            'Wifi' => 'fa-wifi',
                            'TV' => 'fa-tv',
                            'AC' => 'fa-wind',
                            'Minibar' => 'fa-cocktail',
                            'Bath' => 'fa-bath',
                            'View' => 'fa-mountain',
                            'Safe' => 'fa-vault',
                            'Kitchen' => 'fa-utensils'
                        ];
                        foreach (($room->utilities ?? []) as $utility): 
                            $icon = $icons[$utility] ?? 'fa-check-circle';
                        ?>
                        <div style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 1rem; background: var(--slate-50); border-radius: 12px; border: 1px solid var(--slate-100);">
                            <i class="fas <?= $icon ?>" style="color: var(--primary); font-size: 1rem;"></i>
                            <span style="font-size: 0.875rem; font-weight: 600; color: var(--slate-700);"><?= $utility ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Booking History Card -->
        <div class="card">
            <div class="card-header" style="padding: 1.5rem 2rem;">
                <h3 style="font-size: 1.125rem; font-weight: 700;">Lịch sử đặt phòng</h3>
            </div>
            <div class="table-container">
                <table style="width: 100%;">
                    <thead>
                        <tr>
                            <th style="padding-left: 2rem;">Khách hàng</th>
                            <th>Ngày đến</th>
                            <th>Ngày đi</th>
                            <th>Thành tiền</th>
                            <th style="text-align: right; padding-right: 2rem;">Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($history)): ?>
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 4rem 0; color: var(--slate-400); font-size: 0.875rem;">Phòng này chưa có lịch sử đặt.</td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($history as $booking): ?>
                            <tr>
                                <td style="padding-left: 2rem;">
                                    <span style="font-weight: 600; color: var(--slate-900);"><?= $booking->guest_name ?></span>
                                </td>
                                <td><?= date('d/m/Y', strtotime($booking->check_in)) ?></td>
                                <td><?= date('d/m/Y', strtotime($booking->check_out)) ?></td>
                                <td><?= number_format($booking->total_price, 0, ',', '.') ?> ₫</td>
                                <td style="text-align: right; padding-right: 2rem;">
                                    <?php 
                                    $badge = match($booking->status) {
                                        'CheckedIn' => 'badge-success',
                                        'CheckedOut' => 'badge-danger',
                                        'Confirmed' => 'badge-warning',
                                        default => ''
                                    };
                                    ?>
                                    <span class="badge <?= $badge ?>"><?= $booking->status ?></span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Room Inventory Card -->
        <div class="card">
            <div class="card-header" style="padding: 1.5rem 2rem; display: flex; justify-content: space-between; align-items: center;">
                <h3 style="font-size: 1.125rem; font-weight: 700;">Vật tư trong phòng</h3>
                <span style="font-size: 0.75rem; font-weight: 600; color: var(--slate-400); background: var(--slate-50); padding: 0.25rem 0.75rem; border-radius: 20px; border: 1px solid var(--slate-100);">Tổng số: <?= count($inventory) ?> loại</span>
            </div>
            <div class="table-container">
                <table style="width: 100%;">
                    <thead>
                        <tr>
                            <th style="padding-left: 2rem;">Tên vật tư</th>
                            <th>Số lượng</th>
                            <th>Đơn vị</th>
                            <th style="text-align: right; padding-right: 2rem;">Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($inventory)): ?>
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 4rem 0; color: var(--slate-400); font-size: 0.875rem;">Phòng này chưa được gán vật tư.</td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($inventory as $item): ?>
                            <tr>
                                <td style="padding-left: 2rem;">
                                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                                        <div style="width: 32px; height: 32px; border-radius: 8px; background: #e0e7ff; color: #4338ca; display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-box" style="font-size: 0.875rem;"></i>
                                        </div>
                                        <span style="font-weight: 600; color: var(--slate-900);"><?= $item['name'] ?></span>
                                    </div>
                                </td>
                                <td>
                                    <span style="font-weight: 700; color: var(--primary); font-size: 1rem;"><?= $item['qty'] ?></span>
                                </td>
                                <td><span style="font-weight: 500; color: var(--slate-600);"><?= $item['unit'] ?></span></td>
                                <td style="text-align: right; padding-right: 2rem;">
                                    <?php 
                                    $badgeClass = match($item['status']) {
                                        'Available' => 'badge-success',
                                        'Out of Stock' => 'badge-danger',
                                        'Low Stock' => 'badge-warning',
                                        default => 'badge-secondary'
                                    };
                                    ?>
                                    <span class="badge <?= $badgeClass ?>"><?= $item['status'] ?></span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Sidebar Info -->
    <div style="display: flex; flex-direction: column; gap: 1.5rem;">
        <div class="card" style="padding: 1.5rem;">
            <h4 style="font-size: 0.75rem; font-weight: 700; color: var(--slate-400); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 1.25rem;">Trạng thái hiện tại</h4>
            <?php 
                $statusColor = match($room->status) {
                    'Vacant' => '#10b981',
                    'Occupied' => '#ef4444',
                    'Cleaning' => '#f59e0b',
                    'Maintenance' => '#64748b',
                    default => '#000'
                };
            ?>
            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
                <div style="width: 12px; height: 12px; border-radius: 50%; background: <?= $statusColor ?>; box-shadow: 0 0 0 4px <?= $statusColor ?>20;"></div>
                <span style="font-size: 1.25rem; font-weight: 700; color: var(--slate-900);"><?= $room->status ?></span>
            </div>
            
            <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                <div style="display: flex; justify-content: space-between; font-size: 0.875rem;">
                    <span style="color: var(--slate-500);">Sức chứa:</span>
                    <span style="font-weight: 700; color: var(--slate-900);"><?= $room->capacity ?> người</span>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 0.875rem;">
                    <span style="color: var(--slate-500);">Diện tích:</span>
                    <span style="font-weight: 700; color: var(--slate-900);"><?= $room->area ?> m²</span>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 0.875rem;">
                    <span style="color: var(--slate-500);">Vị trí:</span>
                    <span style="font-weight: 700; color: var(--slate-900);">Tầng <?= $room->floor ?></span>
                </div>
            </div>

            <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: var(--border-main); display: flex; flex-direction: column; gap: 0.75rem;">
                <?php if ($room->status === 'Vacant'): ?>
                <a href="index.php?controller=booking&action=create&room_id=<?= $room->id ?>" class="btn-premium" style="width: 100%; justify-content: center; height: 48px; border-radius: 12px;">
                    <i class="fas fa-plus"></i> Đặt phòng ngay
                </a>
                <?php endif; ?>
                
                <a href="index.php?controller=room&action=edit&id=<?= $room->id ?>" class="btn-secondary" style="width: 100%; justify-content: center; height: 48px; border-radius: 12px;">
                    <i class="fas fa-edit"></i> Chỉnh sửa phòng
                </a>
            </div>
        </div>

        <!-- Quick Help -->
        <div style="padding: 1.5rem; background: var(--primary); border-radius: var(--radius-lg); color: #fff; position: relative; overflow: hidden;">
            <i class="fas fa-headset" style="position: absolute; right: -10px; bottom: -10px; font-size: 5rem; opacity: 0.1;"></i>
            <h4 style="font-weight: 700; margin-bottom: 0.5rem;">Cần hỗ trợ?</h4>
            <p style="font-size: 0.8125rem; opacity: 0.8; line-height: 1.5; margin-bottom: 1rem;">Nếu bạn gặp vấn đề trong việc quản lý phòng, vui lòng liên hệ bộ phận kỹ thuật.</p>
            <a href="mailto:support@luxhome.com" style="color: #fff; font-size: 0.8125rem; font-weight: 700; text-decoration: none;">Hotline: 1900 1234</a>
        </div>
    </div>
</div>
