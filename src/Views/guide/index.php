<div class="card" style="padding: 2.5rem; border: none; box-shadow: var(--shadow-lg); background: #fff; border-radius: 24px;">
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 2rem; padding-bottom: 1.5rem; border-bottom: 1px solid var(--slate-100);">
        <div>
            <h1 style="font-size: 2.25rem; font-weight: 800; color: var(--slate-900); letter-spacing: -0.04em;">Trung tâm Hướng dẫn</h1>
            <p style="color: var(--slate-500); margin-top: 0.5rem; font-size: 1rem; font-weight: 500;">
                Tài liệu vận hành hệ thống LuxHome dành cho <span style="color: var(--primary); font-weight: 700;"><?= $role === 'admin' ? 'Quản trị viên' : 'Nhân viên' ?></span>.
            </p>
        </div>
        <div style="width: 64px; height: 64px; background: linear-gradient(135deg, #4f46e5, #312e81); border-radius: 18px; display: flex; align-items: center; justify-content: center; box-shadow: 0 10px 25px -5px rgba(79, 70, 229, 0.4);">
            <i class="fas fa-graduation-cap" style="color: #fff; font-size: 1.75rem;"></i>
        </div>
    </div>

    <!-- Tab Navigation -->
    <div style="display: flex; gap: 1rem; margin-bottom: 3rem; border-bottom: 2px solid var(--slate-50); padding-bottom: 0.5rem;">
        <button onclick="showTab('booking-guide')" class="guide-tab active" id="tab-booking">
            <i class="fas fa-calendar-check"></i> Đặt phòng
        </button>
        <button onclick="showTab('room-guide')" class="guide-tab" id="tab-room">
            <i class="fas fa-door-open"></i> Quản lý phòng
        </button>
        <?php if ($role === 'admin'): ?>
        <button onclick="showTab('admin-guide')" class="guide-tab" id="tab-admin">
            <i class="fas fa-user-shield"></i> Quản trị & Nhân sự
        </button>
        <button onclick="showTab('finance-guide')" class="guide-tab" id="tab-finance">
            <i class="fas fa-coins"></i> Tài chính
        </button>
        <?php endif; ?>
    </div>

    <!-- Tab Contents -->
    <div id="booking-guide" class="guide-content active">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem;">
            <div>
                <h2 style="font-size: 1.5rem; font-weight: 800; color: var(--slate-900); margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.75rem;">
                    <i class="fas fa-clipboard-list" style="color: var(--primary);"></i>
                    Quy trình Đặt phòng chuẩn
                </h2>
                <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                    <div class="step-card">
                        <div class="step-num">1</div>
                        <div>
                            <h4 style="font-weight: 700; color: var(--slate-900);">Kiểm tra phòng trống</h4>
                            <p style="font-size: 0.875rem; color: var(--slate-500); line-height: 1.6;">Truy cập <b>Dashboard</b> hoặc <b>Lịch tuần</b> để xem trạng thái phòng vào ngày khách yêu cầu.</p>
                        </div>
                    </div>
                    <div class="step-card">
                        <div class="step-num">2</div>
                        <div>
                            <h4 style="font-weight: 700; color: var(--slate-900);">Tạo đơn đặt phòng</h4>
                            <p style="font-size: 0.875rem; color: var(--slate-500); line-height: 1.6;">Click trực tiếp vào ô ngày trên <b>Lịch</b> hoặc nút <b>+ Đặt phòng</b>. Nhập thông tin khách hàng (SĐT/CCCD).</p>
                        </div>
                    </div>
                    <div class="step-card">
                        <div class="step-num">3</div>
                        <div>
                            <h4 style="font-weight: 700; color: var(--slate-900);">Xác nhận & Check-in</h4>
                            <p style="font-size: 0.875rem; color: var(--slate-500); line-height: 1.6;">Khi khách đến, chuyển trạng thái sang <b>Checked In</b> để bắt đầu tính giờ/ngày ở.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div style="background: var(--slate-900); border-radius: 24px; padding: 2.5rem; color: #fff;">
                <h3 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1.5rem; color: #fff;">Lưu ý quan trọng</h3>
                <ul style="list-style: none; padding: 0; display: flex; flex-direction: column; gap: 1rem;">
                    <li style="display: flex; gap: 1rem; font-size: 0.9375rem; color: rgba(255,255,255,0.7);">
                        <i class="fas fa-info-circle" style="color: var(--primary); margin-top: 0.25rem;"></i>
                        <span>Luôn yêu cầu khách xuất trình CCCD để đối chiếu thông tin trên hệ thống.</span>
                    </li>
                    <li style="display: flex; gap: 1rem; font-size: 0.9375rem; color: rgba(255,255,255,0.7);">
                        <i class="fas fa-info-circle" style="color: var(--primary); margin-top: 0.25rem;"></i>
                        <span>Tiền đặt cọc (nếu có) phải được ghi nhận vào mục <b>Ghi chú</b> của đơn đặt.</span>
                    </li>
                    <li style="display: flex; gap: 1rem; font-size: 0.9375rem; color: rgba(255,255,255,0.7);">
                        <i class="fas fa-exclamation-triangle" style="color: #f59e0b; margin-top: 0.25rem;"></i>
                        <span>Không được xóa đơn đặt phòng đã Check-in, chỉ được chuyển trạng thái Cancelled nếu có sai sót.</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div id="room-guide" class="guide-content">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
            <div class="guide-card">
                <i class="fas fa-broom" style="font-size: 2rem; color: var(--primary); margin-bottom: 1.5rem;"></i>
                <h3 style="font-weight: 700; margin-bottom: 1rem;">Cập nhật trạng thái dọn dẹp</h3>
                <p style="font-size: 0.875rem; color: var(--slate-500); line-height: 1.6;">Sau khi khách Check-out, phòng tự động chuyển sang <b>Cleaning</b> (Màu xanh dương). Nhân viên dọn dẹp cần xác nhận hoàn tất để chuyển về <b>Available</b>.</p>
            </div>
            <div class="guide-card">
                <i class="fas fa-tools" style="font-size: 2rem; color: #f59e0b; margin-bottom: 1.5rem;"></i>
                <h3 style="font-weight: 700; margin-bottom: 1rem;">Báo cáo sự cố/Bảo trì</h3>
                <p style="font-size: 0.875rem; color: var(--slate-500); line-height: 1.6;">Nếu phòng có hư hỏng, chuyển trạng thái sang <b>Maintenance</b>. Phòng này sẽ không thể đặt cho đến khi trạng thái được khôi phục.</p>
            </div>
            <div class="guide-card">
                <i class="fas fa-tags" style="font-size: 2rem; color: #10b981; margin-bottom: 1.5rem;"></i>
                <h3 style="font-weight: 700; margin-bottom: 1rem;">Điều chỉnh loại phòng</h3>
                <p style="font-size: 0.875rem; color: var(--slate-500); line-height: 1.6;">Admin có thể thêm các <b>Tiện ích</b> (Wifi, Buffet, Tivi) cho từng loại phòng để tăng giá trị dịch vụ.</p>
            </div>
        </div>
    </div>

    <?php if ($role === 'admin'): ?>
    <div id="admin-guide" class="guide-content">
        <div style="background: var(--slate-50); border-radius: 20px; padding: 2rem; margin-bottom: 2rem; border: 1px solid var(--slate-100);">
            <h3 style="font-size: 1.25rem; font-weight: 800; margin-bottom: 1.5rem; color: var(--slate-900);">Quản lý Nhân sự & Phân quyền</h3>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                <div>
                    <h4 style="font-size: 1rem; font-weight: 700; margin-bottom: 0.75rem;">Phân quyền người dùng</h4>
                    <ul style="font-size: 0.875rem; color: var(--slate-600); display: flex; flex-direction: column; gap: 0.5rem;">
                        <li><b>Admin:</b> Toàn quyền hệ thống, xem báo cáo tài chính, quản lý lương.</li>
                        <li><b>Receptionist:</b> Quản lý đặt phòng, khách hàng, sơ đồ phòng.</li>
                        <li><b>Maintenance:</b> Chỉ quản lý trạng thái dọn dẹp và vật tư.</li>
                    </ul>
                </div>
                <div>
                    <h4 style="font-size: 1rem; font-weight: 700; margin-bottom: 0.75rem;">Bảo mật tài khoản</h4>
                    <p style="font-size: 0.875rem; color: var(--slate-600); line-height: 1.6;">Sử dụng tính năng <b>Reset Password</b> trong tab Nhân sự nếu nhân viên quên mật khẩu. Khuyến khích thay đổi mật khẩu định kỳ 3 tháng/lần.</p>
                </div>
            </div>
        </div>
    </div>

    <div id="finance-guide" class="guide-content">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem;">
             <div>
                <h2 style="font-size: 1.5rem; font-weight: 800; color: var(--slate-900); margin-bottom: 1.5rem;">Quy trình Tài chính</h2>
                <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                    <div class="step-card" style="background: #ecfdf5; border-color: #d1fae5;">
                        <div class="step-num" style="background: #10b981;">1</div>
                        <div>
                            <h4 style="font-weight: 700; color: #065f46;">Đối soát doanh thu</h4>
                            <p style="font-size: 0.875rem; color: #065f46;">Hệ thống tự động tổng hợp từ các đơn Check-out. Kiểm tra tại tab <b>Tài chính</b>.</p>
                        </div>
                    </div>
                    <div class="step-card" style="background: #fff7ed; border-color: #ffedd5;">
                        <div class="step-num" style="background: #f59e0b;">2</div>
                        <div>
                            <h4 style="font-weight: 700; color: #9a3412;">Quản lý Chi phí (Expense)</h4>
                            <p style="font-size: 0.875rem; color: #9a3412;">Nhập các hóa đơn điện, nước, vật tư vào mục <b>Thu chi</b> để tính lợi nhuận ròng.</p>
                        </div>
                    </div>
                    <div class="step-card" style="background: #eef2ff; border-color: #e0e7ff;">
                        <div class="step-num" style="background: #4f46e5;">3</div>
                        <div>
                            <h4 style="font-weight: 700; color: #3730a3;">Chi trả lương (Payroll)</h4>
                            <p style="font-size: 0.875rem; color: #3730a3;">Vào <b>Tài chính</b> > <b>Tính lương</b>. Hệ thống tự động lập bảng lương dựa trên mức lương cơ bản của nhân viên.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div style="background: #fff; border: 2px dashed var(--slate-200); border-radius: 24px; padding: 2rem; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center;">
                <div style="width: 80px; height: 80px; background: #eef2ff; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--primary); margin-bottom: 1.5rem; font-size: 2rem;">
                    <i class="fas fa-file-invoice-dollar"></i>
                </div>
                <h4 style="font-weight: 800; color: var(--slate-900); margin-bottom: 0.75rem;">Kết xuất báo cáo</h4>
                <p style="font-size: 0.875rem; color: var(--slate-500); line-height: 1.6; max-width: 280px;">Sử dụng nút <b>Xuất báo cáo</b> để tải file CSV phục vụ việc báo cáo thuế hoặc lưu trữ ngoại tuyến.</p>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div style="margin-top: 5rem; padding: 2rem; background: var(--slate-900); border-radius: 24px; display: flex; gap: 2rem; align-items: center; color: #fff; box-shadow: 0 20px 40px -10px rgba(15, 23, 42, 0.3);">
        <div style="width: 64px; height: 64px; border-radius: 50%; background: rgba(255,255,255,0.1); display: flex; align-items: center; justify-content: center; color: #fff; font-size: 1.5rem;">
            <i class="fas fa-headset"></i>
        </div>
        <div>
            <p style="font-size: 1.125rem; font-weight: 800;">Bạn cần hỗ trợ trực tiếp?</p>
            <p style="font-size: 0.875rem; color: rgba(255,255,255,0.6); margin-top: 0.25rem;">Liên hệ đội ngũ kỹ thuật tại <b style="color: var(--primary);">support@luxhome.vn</b> hoặc Hotline <b style="color: var(--primary);">024 123 456</b></p>
        </div>
        <button class="btn-premium" style="margin-left: auto; border: none; padding: 0.875rem 2rem;">Yêu cầu hỗ trợ</button>
    </div>
</div>

<script>
function showTab(tabId) {
    // Hide all contents
    document.querySelectorAll('.guide-content').forEach(content => {
        content.classList.remove('active');
    });
    // Deactivate all tabs
    document.querySelectorAll('.guide-tab').forEach(tab => {
        tab.classList.remove('active');
    });
    
    // Show selected
    document.getElementById(tabId).classList.add('active');
    event.currentTarget.classList.add('active');
}
</script>

<style>
.guide-tab {
    padding: 0.875rem 1.5rem;
    background: transparent;
    border: none;
    font-weight: 700;
    color: var(--slate-500);
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-size: 0.9375rem;
    transition: 0.2s;
    border-radius: 12px;
}
.guide-tab:hover {
    color: var(--primary);
    background: var(--slate-50);
}
.guide-tab.active {
    color: var(--primary);
    background: #eef2ff;
}
.guide-tab i {
    font-size: 1rem;
}

.guide-content {
    display: none;
    animation: fadeIn 0.4s ease-out;
}
.guide-content.active {
    display: block;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.step-card {
    padding: 1.25rem;
    background: #fff;
    border: 1px solid var(--slate-100);
    border-radius: 16px;
    display: flex;
    gap: 1.25rem;
    align-items: flex-start;
    transition: 0.3s;
}
.step-card:hover {
    border-color: var(--primary);
    box-shadow: var(--shadow-sm);
}
.step-num {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    background: var(--primary);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    font-size: 0.875rem;
    flex-shrink: 0;
}

.guide-card {
    padding: 2.5rem;
    background: #fff;
    border: 1px solid var(--slate-100);
    border-radius: 24px;
    transition: 0.3s;
}
.guide-card:hover {
    transform: translateY(-5px);
    border-color: var(--primary);
    box-shadow: var(--shadow-md);
}
</style>
