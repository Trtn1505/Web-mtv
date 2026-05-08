<?php
// contact.php
// Trang liên hệ

session_start();
require_once 'config/db.php';

$page_title = 'Liên hệ';
$success = false;
$error = '';

// Xử lý form submit
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = escape_input($_POST['name'] ?? '');
    $phone = escape_input($_POST['phone'] ?? '');
    $email = escape_input($_POST['email'] ?? '');
    $message = escape_input($_POST['message'] ?? '');

    if(empty($name) || empty($phone) || empty($message)) {
        $error = 'Vui lòng điền đầy đủ Tên, Số điện thoại và Nội dung!';
    } else {
        if(add_record('contacts', [
            'name' => $name,
            'phone' => $phone,
            'email' => $email,
            'message' => $message
        ])) {
            $success = true;
        } else {
            $error = 'Lỗi khi gửi liên hệ. Vui lòng thử lại!';
        }
    }
}

include 'includes/header.php';
?>

<style>
/* CSS Độc lập cho form liên hệ để giao diện chuẩn đẹp */
.contact-section {
    background-color: #f8fafc;
    padding: 4rem 0;
}
.contact-wrapper {
    max-width: 800px;
    margin: 0 auto;
}
.contact-info-bar {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
    margin-bottom: 2rem;
    justify-content: center;
}
.contact-info-pill {
    display: flex;
    align-items: center;
    gap: 10px;
    background: white;
    padding: 12px 24px;
    border-radius: 99px;
    text-decoration: none;
    color: #1e293b;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    font-weight: 600;
}
.contact-info-pill i {
    color: #10b981;
}
.custom-form-group {
    margin-bottom: 1.5rem;
}
.custom-form-group label {
    display: block !important;
    margin-bottom: 0.5rem !important;
    font-weight: 600 !important;
    color: #1e293b !important;
    font-size: 0.95rem !important;
}
.custom-form-group input, 
.custom-form-group textarea {
    display: block !important;
    width: 100% !important;
    padding: 14px 16px !important;
    border: 1.5px solid #e2e8f0 !important;
    border-radius: 12px !important;
    font-family: inherit !important;
    font-size: 1rem !important;
    background-color: white !important;
    color: #1e293b !important;
    box-sizing: border-box !important;
    transition: all 0.3s ease !important;
}
.custom-form-group input:focus, 
.custom-form-group textarea:focus {
    outline: none !important;
    border-color: #10b981 !important;
    box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.15) !important;
}
.form-grid-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.5rem;
}
@media (max-width: 640px) {
    .form-grid-2 {
        grid-template-columns: 1fr;
        gap: 0;
    }
}
.btn-submit-contact {
    width: 100%;
    padding: 16px;
    font-size: 1.1rem;
    border-radius: 12px;
    background: #10b981;
    color: white;
    border: none;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}
.btn-submit-contact:hover {
    background: #059669;
}
</style>

<section class="section contact-section">
    <div class="container">
        <div class="section-header">
            <h2>Gửi tin nhắn cho chúng tôi</h2>
            <p>Chúng tôi luôn sẵn sàng hỗ trợ và tư vấn giải pháp năng lượng tốt nhất cho bạn.</p>
        </div>

        <div class="contact-wrapper">
            
            <div class="contact-info-bar">
                <a href="tel:0789686565" class="contact-info-pill">
                    <i class="fas fa-phone-alt"></i> 0789 68 65 65
                </a>
                <a href="mailto:info@solar.vn" class="contact-info-pill">
                    <i class="fas fa-envelope"></i> info@solar.vn
                </a>
            </div>

            <div class="card" style="padding: 1rem;">
                <div class="card-content">
                    <?php if($success): ?>
                        <div class="alert alert-success" style="margin-bottom: 2rem; background: #dcfce7; color: #166534; padding: 15px; border-radius: 12px; font-weight: 500;">
                            <i class="fas fa-check-circle"></i> Cảm ơn bạn! Yêu cầu đã được gửi thành công, chúng tôi sẽ sớm liên hệ lại.
                        </div>
                    <?php endif; ?>

                    <?php if($error): ?>
                        <div class="alert alert-danger" style="margin-bottom: 2rem; background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 12px; font-weight: 500;">
                            <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="form-grid-2">
                            <div class="custom-form-group">
                                <label for="name">Họ và tên *</label>
                                <input type="text" id="name" name="name" placeholder="Ví dụ: Nguyễn Văn A" required>
                            </div>

                            <div class="custom-form-group">
                                <label for="phone">Số điện thoại *</label>
                                <input type="tel" id="phone" name="phone" placeholder="09xx xxx xxx" required>
                            </div>
                        </div>

                        <div class="custom-form-group">
                            <label for="email">Địa chỉ Email (Không bắt buộc)</label>
                            <input type="email" id="email" name="email" placeholder="email@cuaban.com">
                        </div>

                        <div class="custom-form-group">
                            <label for="message">Nội dung cần tư vấn *</label>
                            <textarea id="message" name="message" placeholder="Xin chào, tôi cần tư vấn về hệ thống điện mặt trời..." style="min-height: 150px; resize: vertical;" required></textarea>
                        </div>

                        <button type="submit" class="btn-submit-contact">
                            <i class="fas fa-paper-plane"></i> Gửi Yêu Cầu Tư Vấn
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>