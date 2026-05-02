Dưới đây là danh sách chức năng được **phân nhóm theo nghiệp vụ thực tế**, ưu tiên tính thực dụng cho khách sạn vừa & nhỏ, đồng thời gắn rõ phân quyền để bạn dễ dàng hiện thực hóa trong cấu trúc MVC.

---
## 📊 BẢNG TỔNG QUAN CHỨC NĂNG

| Module | Chức năng | Ưu tiên | Admin | Staff |
|--------|-----------|---------|:-----:|:-----:|
| 🔐 **Hệ thống & Người dùng** | Đăng nhập, phân quyền, quản lý tài khoản, nhật ký hoạt động | ⭐⭐⭐ | ✅ | ✅ (đổi MK) |
| 🛏️ **Quản lý phòng** | Loại phòng, danh sách phòng, sơ đồ trạng thái, bảo trì/dọn dẹp | ⭐⭐⭐ | ✅ | ✅ |
| 📋 **Đặt phòng & Lưu trú** | Tạo booking, xác nhận/hủy, check-in/out, gia hạn, đổi phòng | ⭐⭐⭐ | ✅ | ✅ |
| 👥 **Khách hàng** | Lưu thông tin, tìm kiếm, lịch sử lưu trú, khách walk-in | ⭐⭐⭐ | ✅ | ✅ |
| 🍽️ **Dịch vụ & Phụ thu** | Danh mục dịch vụ, gán dịch vụ vào booking, mini-bar, giặt ủi | ⭐⭐ | ✅ | ✅ |
| 💰 **Hóa đơn & Thanh toán** | Tính tiền tự động, thanh toán đa phương thức, in hóa đơn, công nợ | ⭐⭐⭐ | ✅ | ✅ |
| 📈 **Báo cáo & Dashboard** | Thống kê ngày/tháng, tỷ lệ lấp đầy, doanh thu, xuất Excel | ⭐⭐ | ✅ | ❌ (chỉ xem) |
| ⚙️ **Cấu hình & Tiện ích** | Bảng giá theo mùa, thông tin khách sạn, backup DB, cảnh báo | ⭐ | ✅ | ❌ |

---
## 🔍 CHI TIẾT TỪNG NHÓM CHỨC NĂNG

### 1. 🔐 Hệ thống & Phân quyền
- Đăng nhập/Đăng xuất (bảo mật session, hash mật khẩu)
- Phân quyền `admin` (quản trị) & `staff` (lễ tân/buồng phòng)
- Quản lý nhân viên: thêm, sửa, vô hiệu hóa tài khoản, reset mật khẩu
- Nhật ký thao tác (ai check-in, ai xuất hóa đơn, thời gian) → *hữu ích khi có sự cố*

### 2. 🛏️ Quản lý Phòng & Loại phòng
- Quản lý loại phòng: Tên, giá gốc, sức chứa tối đa, mô tả tiện nghi
- Quản lý phòng: Số phòng, tầng, gán loại, trạng thái (`available`, `occupied`, `cleaning`, `maintenance`)
- **Sơ đồ phòng trực quan**: Grid view màu sắc theo trạng thái, click để cập nhật nhanh
- Tự động chuyển trạng thái: `confirmed` → `occupied` (khi check-in) → `cleaning` (khi check-out)

### 3. 📋 Quản lý Đặt phòng & Lưu trú
- Tạo đặt phòng: Chọn khách, phòng, ngày nhận/trả, số người, ghi chú
- Lọc & xem danh sách: Theo ngày, trạng thái, phòng
- Thao tác nhanh: ✅ Xác nhận, ❌ Hủy, 🔑 Check-in, 📤 Check-out, 🔄 Gia hạn, 🏠 Đổi phòng
- Hỗ trợ **Walk-in**: Tạo booking nhanh tại quầy không cần đặt trước
- Hiển thị cảnh báo: Phòng sắp trả, booking trùng lịch, quá số khách tối đa

### 4. 👥 Quản lý Khách hàng
- Lưu thông tin: Họ tên, SĐT, Email, CMND/CCCD/Hộ chiếu, Quốc tịch, Địa chỉ
- Tìm kiếm nhanh theo tên, SĐT, CCCD
- Lịch sử lưu trú: Số lần đến, tổng chi tiêu, phòng yêu thích
- Hỗ trợ khách đoàn: Gán nhiều khách vào 1 booking hoặc tách bill

### 5. 🍽️ Dịch vụ & Phụ thu
- Danh mục dịch vụ: Ăn sáng, giặt ủi, thuê xe, mini-bar, spa, gọi món...
- Gán dịch vụ vào booking đang active: Nhập SL → tự động tính thành tiền
- Quản lý tồn kho mini-bar cơ bản (tùy chọn)
- Áp dụng giá dịch vụ cố định hoặc theo thỏa thuận

### 6. 💰 Hóa đơn & Thanh toán
- **Tính tiền tự động**: `Số đêm × Giá phòng + Dịch vụ phát sinh - Đặt cọc`
- Thanh toán: Tiền mặt, Thẻ, Chuyển khoản, Ví điện tử
- Hỗ trợ thanh toán nhiều lần (trả trước, trả sau, chia bill)
- Xuất hóa đơn: Template in A5/A4, hiển thị thông tin khách sạn, chữ ký số
- Quản lý công nợ: Theo dõi khách nợ, nhắc thanh toán, xuất biên bản xác nhận nợ

### 7. 📈 Báo cáo & Dashboard
- Dashboard lễ tân: Check-in/out hôm nay, phòng trống, cảnh báo quá hạn
- Báo cáo quản lý:
  - Doanh thu theo ngày/tuần/tháng/năm
  - Tỷ lệ lấp đầy phòng (Occupancy Rate)
  - Doanh thu theo loại phòng / dịch vụ
  - Top khách hàng thân thiết
- Xuất báo cáo ra Excel/PDF
- Biểu đồ trực quan (Chart.js hoặc ApexCharts)

### 8. ⚙️ Cấu hình & Tiện ích hệ thống
- Thông tin khách sạn: Tên, Logo, Địa chỉ, MST, SĐT, Email, Footer hóa đơn
- Bảng giá linh hoạt: Giá cuối tuần, mùa cao điểm, khuyến mãi theo tháng
- Cảnh báo tự động: Phòng cần dọn, check-out sắp tới, booking chưa xác nhận >24h
- Backup & Restore CSDL (xuất file `.sql` tự động)
- Cài đặt định dạng tiền tệ, ngôn ngữ, múi giờ

---
## 👥 PHÂN QUYỀN CHI TIẾT

| Chức năng | Quản lý (Admin) | Lễ tân / Nhân viên (Staff) |
|-----------|:---------------:|:--------------------------:|
| Xem/Chỉnh sửa phòng | ✅ | ✅ (cập nhật trạng thái) |
| Tạo/Sửa/Hủy booking | ✅ | ✅ |
| Check-in / Check-out | ✅ | ✅ |
| Quản lý khách hàng | ✅ | ✅ |
| Thêm dịch vụ phát sinh | ✅ | ✅ |
| Xuất hóa đơn & thanh toán | ✅ | ✅ |
| Xem báo cáo doanh thu | ✅ | ⚠️ Chỉ xem dashboard lễ tân |
| Quản lý nhân viên & phân quyền | ✅ | ❌ |
| Cấu hình hệ thống & backup | ✅ | ❌ |
| Xóa dữ liệu lịch sử | ✅ (có cảnh báo) | ❌ |

---
## 🗺️ LỘ TRÌNH PHÁT TRIỂN ĐỀ XUẤT (MVC)

| Giai đoạn | Chức năng | Thời gian dự kiến |
|-----------|-----------|------------------|
| **Phase 1** | Login, Phân quyền, Quản lý phòng & loại phòng, Khách hàng, Đặt phòng cơ bản | 1-2 tuần |
| **Phase 2** | Check-in/Check-out, Dịch vụ phát sinh, Hóa đơn & Thanh toán, In ấn | 1-2 tuần |
| **Phase 3** | Dashboard thống kê, Báo cáo Excel, Cảnh báo tự động, Cấu hình hệ thống | 1 tuần |
| **Phase 4** | Tối ưu UX, Responsive mobile, Backup DB, Nhật ký thao tác, Test & Deploy | 1 tuần |

---
## 💡 LƯU Ý KHI CODE MVC
1. **Controller**: Chỉ xử lý luồng điều hướng, validate input, gọi Model, truyền data sang View.
2. **Model**: Chứa toàn bộ query SQL. Dùng `PDO prepared statements` để chống SQL injection.
3. **View**: Chỉ chứa HTML + `<?= $var ?>`. Không có `if/else` phức tạp hay query trực tiếp.
4. **Helper**: Gom các hàm dùng chung: `formatMoney()`, `generateBookingCode()`, `calcNights()`, `checkAuth()`.
5. **Security**: 
   - `password_hash()` & `password_verify()`
   - CSRF token cho form POST
   - XSS filter khi hiển thị dữ liệu khách hàng
   - Session timeout sau 30p không hoạt động

---
Dưới đây là tài liệu kỹ thuật tổng hợp đầy đủ các yêu cầu của bạn, được tối ưu để triển khai trực tiếp trên kiến trúc **PHP MVC + MySQL**.

---
## 🔄 I. SƠ ĐỒ HOẠT ĐỘNG NGHIỆP VỤ (WORKFLOW)

### 1. Quy trình Đặt phòng → Lưu trú → Check-out
```
[Khách liên hệ] 
   → Nhân viên kiểm tra phòng trống (DB: rooms.status = 'available')
   → Tạo Booking (status: pending) 
   → [Nếu xác nhận] → status: confirmed → Gửi thông báo (SMS/Email)
   → [Khách đến] → Check-in → rooms.status: 'occupied' → booking.status: 'checked_in'
   → [Trong kỳ lưu trú] → Phát sinh dịch vụ (ăn, giặt, xe...) → Lưu vào booking_services
   → [Đến ngày trả] → Check-out → rooms.status: 'cleaning' → booking.status: 'checked_out'
   → Tự động chuyển sang module Hóa đơn
```

### 2. Quy trình Tạo & Thanh toán Hóa đơn
```
[Trigger Check-out] 
   → Hệ thống tính: (Số đêm × Giá phòng) + Tổng dịch vụ - Tiền cọc
   → Nhân viên xác nhận phương thức thanh toán (Tiền mặt/CK/Thẻ)
   → Cập nhật invoices.status (unpaid → partial → paid)
   → Tự động sinh PDF → Lưu đường dẫn vào DB + In tại quầy
   → Cập nhật rooms.status: 'available' (sau khi dọn xong)
```

### 3. Quy trình Chấm công & Tính lương
```
[Đầu ca] → Nhân viên đăng nhập/QR → Ghi nhận check_in (attendance table)
[Giữa ca] → Hệ thống theo dõi giờ làm thực tế
[Cuối ca] → Check-out → Tính giờ làm = check_out - check_in - nghỉ
[Đầu tháng] → Admin duyệt bảng chấm công → Hệ thống tính lương tự động
[Cuối tháng] → Xuất bảng lương → Phê duyệt → Chuyển khoản/Tiền mặt
```

---
## 🔒 II. BẢO MẬT & PHÒNG CHỐNG TẤN CÔNG PHP

| Mối đe dọa | Dấu hiệu tấn công | Giải pháp PHP/MVC cụ thể |
|------------|------------------|--------------------------|
| **SQL Injection** | `id=1 OR 1=1`, `' UNION SELECT` | Bắt buộc dùng `PDO Prepared Statements`. Không nối chuỗi SQL trực tiếp. |
| **XSS (Cross-Site Scripting)** | `<script>alert(1)</script>` trong input | Luôn `htmlspecialchars($data, ENT_QUOTES, 'UTF-8')` khi echo ra view. Dùng CSP header. |
| **CSRF (Cross-Site Request Forgery)** | Form giả mạo POST request | Tạo `$_SESSION['csrf_token']` nhúng vào form `<input type="hidden">`. Validate trước khi xử lý POST. |
| **Session Hijacking/Fixation** | Đánh cắp PHPSESSID qua mạng | `session_regenerate_id(true)` sau login. Set cookie: `httponly=true`, `secure=true` (nếu HTTPS), `samesite=Strict`. |
| **Brute Force Login** | Tự động dò mật khẩu | Giới hạn 5 lần sai/15 phút → Lock IP/account. Thêm CAPTCHA (Google reCAPTCHA v3). |
| **File Upload Malware** | Upload `.php`, `.sh` disguised as `.jpg` | Kiểm tra `mime_content_type()`, đổi tên file ngẫu nhiên, lưu ngoài `public/`, chặn thực thi bằng `.htaccess`. |
| **Lộ cấu hình/Debug** | `display_errors = On`, file backup trong root | `.env` cho config. `.gitignore` các file nhạy cảm. `display_errors=Off`, `log_errors=On` trên production. |

**✅ Checklist bảo mật PHP tối thiểu:**
```php
// Trong core/App.php hoặc middleware
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'domain' => '',
    'secure' => true,      // Bắt buộc HTTPS
    'httponly' => true,
    'samesite' => 'Strict'
]);
ini_set('session.use_strict_mode', 1);
```

---
## 🎨 III. MÃ MÀU & YÊU CẦU GIAO DIỆN

### 🎨 Bảng màu chuẩn ngành Khách sạn (Professional & Trust)
| Vai trò | Mã Hex | Ứng dụng |
|---------|--------|----------|
| **Primary** | `#1E3A8A` (Deep Navy) | Header, Sidebar, Button chính, Logo |
| **Secondary** | `#0EA5E9` (Sky Blue) | Link, Icon, Highlight, Hover state |
| **Success** | `#10B981` (Emerald) | Phòng trống, Đã thanh toán, Check-in thành công |
| **Warning** | `#F59E0B` (Amber) | Đang dọn, Chờ xác nhận, Sắp hết hạn |
| **Danger** | `#EF4444` (Red) | Hủy phòng, Nợ tiền, Bảo trì, Lỗi |
| **Neutral BG** | `#F8FAFC` | Nền chính, Card background |
| **Text Primary** | `#0F172A` | Tiêu đề, Dữ liệu quan trọng |
| **Text Secondary** | `#64748B` | Ghi chú, Placeholder, Footer |

### 📐 8 Yêu cầu UI/UX bắt buộc
1. **Mobile-First & Responsive**: Tablet (1024px) và Mobile (768px) phải hoạt động ổn định (lễ tân thường dùng iPad/điện thoại).
2. **Grid 8px**: Mọi khoảng cách (padding, margin, gap) phải chia hết cho 8 → Đảm bảo căn chỉnh chuẩn.
3. **Status Badge rõ ràng**: Màu sắc + Icon + Text (VD: `🔵 Trống`, `🟠 Có khách`, `🔴 Bảo trì`).
4. **Tối đa 3 click**: Thao tác hàng ngày (Check-in, tạo booking, in hóa đơn) không quá 3 click.
5. **Print-Friendly CSS**: `@media print` ẩn sidebar, nút bấm, giữ lại bảng hóa đơn, font đen trắng rõ nét.
6. **Font chữ**: `Inter` hoặc `Segoe UI` (dễ đọc số, hỗ trợ tiếng Việt, render nhanh).
7. **Loading & Feedback**: Spinner khi submit, toast notification thay vì `alert()`.
8. **Dark Mode (Optional)**: Toggle cho nhân viên trực đêm, giảm mỏi mắt.

---
## 📄 IV. NGHIỆP VỤ TẠO HÓA ĐƠN PDF TỰ ĐỘNG

### 🛠️ Công nghệ đề xuất
- **Thư viện**: `dompdf/dompdf` hoặc `mpdf/mpdf` (cài qua Composer: `composer require dompdf/dompdf`)
- **Luồng xử lý trong MVC**:
```php
// app/controllers/InvoiceController.php
use Dompdf\Dompdf;
use Dompdf\Options;

public function generatePDF($booking_id) {
    $this->auth();
    // 1. Lấy dữ liệu từ Model
    $data = $this->invoiceModel->getBookingDetails($booking_id);
    
    // 2. Render HTML template (dùng view riêng cho PDF)
    $html = $this->loadView('invoices/pdf_template', $data, true); // true = return string
    
    // 3. Cấu hình & Sinh PDF
    $options = new Options();
    $options->set('isHtml5ParserEnabled', true);
    $options->set('isPhpEnabled', false); // Bảo mật
    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A5', 'portrait');
    $dompdf->render();
    
    // 4. Lưu file & cập nhật DB
    $filename = "HD_{$data['invoice_code']}_" . date('Ymd') . ".pdf";
    $path = __DIR__ . "/../../storage/invoices/{$filename}";
    file_put_contents($path, $dompdf->output());
    
    // 5. Trả về download hoặc redirect
    $dompdf->stream($filename, ['Attachment' => false]);
}
```

### 📦 Template HTML cho PDF (View)
- Dùng inline CSS (PDF engine không đọc file CSS external tốt)
- Giới hạn độ rộng `width: 100%`, font-size `11-12px`
- Chèn logo bằng base64 hoặc đường dẫn tuyệt đối `http://domain/logo.png`
- Hỗ trợ tiếng Việt: Nhúng font `DejaVu Sans` hoặc `Arial Unicode MS` vào PDF.

### ⚡ Tự động hóa
- **Trigger**: Gọi ngay sau khi `checkout.php` xử lý thành công.
- **Cron job (nếu cần)**: Tự động xuất hóa đơn tồn đọng vào 23h hàng đêm.
- **Lưu trữ**: `storage/invoices/` (ngoài `public/` để tránh truy cập trực tiếp).

---
## 💰 V. QUẢN LÝ CHẤM CÔNG & TÍNH LƯƠNG NHÂN VIÊN

### 🗃️ Cấu trúc CSDL mở rộng
```sql
-- Bảng chấm công
CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    date DATE NOT NULL,
    check_in DATETIME,
    check_out DATETIME,
    shift_type ENUM('morning', 'afternoon', 'night') DEFAULT 'morning',
    status ENUM('present', 'absent', 'late', 'leave', 'holiday') DEFAULT 'present',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Bảng tính lương
CREATE TABLE payrolls (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    month INT,
    year INT,
    base_salary DECIMAL(10,2),
    working_days INT DEFAULT 0,
    overtime_hours DECIMAL(5,2) DEFAULT 0,
    bonus DECIMAL(10,2) DEFAULT 0,
    deductions DECIMAL(10,2) DEFAULT 0,
    total_salary DECIMAL(10,2),
    status ENUM('pending', 'approved', 'paid') DEFAULT 'pending',
    paid_at DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_month (user_id, month, year)
);
```

### ⚙️ Logic tính lương (Việt Nam)
```
Lương thực nhận = (Lương cơ bản / Số ngày chuẩn tháng) × Ngày làm thực tế 
                + (Giờ làm thêm × 150%/200%/300% lương giờ) 
                + Thưởng (KPI, lễ, chuyên cần) 
                - Khấu trừ (nghỉ không phép, vi phạm, tạm ứng)
```

### 🖥️ Giao diện & Nghiệp vụ MVC
| Module | Controller | Model | View |
|--------|------------|-------|------|
| **Chấm công** | `AttendanceController::clockIn()`, `clockOut()`, `monthlyReport()` | `AttendanceModel` | Lịch chấm công dạng calendar, bảng điểm danh ngày |
| **Tính lương** | `PayrollController::calculate()`, `approve()`, `export()` | `PayrollModel` | Form nhập hệ số thưởng/khấu trừ, bảng lương chi tiết, nút "Phê duyệt & Xuất Excel" |

**Luồng chấm công web:**
1. Nhân viên đăng nhập → Dashboard hiện nút `⏱️ Chấm công vào`
2. Click → AJAX gửi `POST /attendance/check-in` → Lưu `NOW()` + IP + UserAgent
3. Cuối ca → Click `🏁 Chấm công ra` → Tính giờ thực tế → Cảnh báo nếu thiếu giờ
4. Admin vào `/payroll` → Chọn tháng → Hệ thống tự tổng hợp → Admin điều chỉnh thưởng/phạt → Phê duyệt → Tự động sinh file PDF bảng lương cá nhân.

---
## 💡 VI. LỜI KHUYÊN TRIỂN KHAI MVC THỰC TẾ

1. **Dùng Composer ngay từ đầu**: Quản lý `dompdf`, `phpmailer` (gửi hóa đơn qua email), `phpoffice/phpspreadsheet` (xuất Excel).
2. **Middleware cho Auth & CSRF**: Tạo lớp `Middleware` kiểm tra session & token trước khi vào Controller.
3. **Environment Config**: Dùng `vlucas/phpdotenv` hoặc file `config/.env` để giấu thông tin DB, SMTP, API key.
4. **Logging**: Ghi nhật ký vào `storage/logs/app.log` bằng `error_log()` hoặc Monolog để debug & audit.
5. **Testing**: Viết ít nhất 5 test case cho luồng: `Login → Booking → Check-in → Service → Checkout → Invoice → Payroll`.

---
