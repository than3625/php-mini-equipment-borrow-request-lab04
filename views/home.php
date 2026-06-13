<h1>Mini Equipment Borrow Request Portal</h1>
<p>Hệ thống quản lý form mượn thiết bị và kiểm soát phiên đăng nhập an toàn.</p>

<div class="grid">
    <div class="card">
        <h2>Secure Borrow Form</h2>
        <p>Đọc thông tin mượn thiết bị an toàn bằng POST, trim dữ liệu đầu vào và escape output chống XSS khi hiển thị.</p>
    </div>
    
    <div class="card">
        <h2>Validation + PRG</h2>
        <p>Hiển thị lỗi, giữ lại dữ liệu cũ đã nhập và redirectđể tránh gửi trùng yêu cầu mượn đồ.</p>
    </div>
    
    <div class="card">
        <h2>Anti-spam Bot</h2>
        <p>Sử dụng ô ẩn Honeypot và cơ chế giới hạn tần suất gửi (Rate Limit) để chặn các hành vi gửi yêu cầu spam liên tục.</p>
    </div>
    
    <div class="card">
        <h2>Login & Session Guard</h2>
        <p>Bảo mật Cookie phiên (HttpOnly, SameSite), tự động đổi Session ID khi đăng nhập thủ kho và tự động đăng xuất (Timeout) khi bất động.</p>
    </div>
</div>