<?php include 'includes/header.php'; ?>

<div class="container my-5">
    <h2 class="text-center mb-4">Liên hệ</h2>
    <div class="row">
        <div class="col-md-6">
            <form>
                <div class="mb-3">
                    <label for="name" class="form-label">Họ và tên</label>
                    <input type="text" class="form-control" id="name" placeholder="Nhập họ tên của bạn">
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" placeholder="Nhập email">
                </div>
                <div class="mb-3">
                    <label for="message" class="form-label">Nội dung</label>
                    <textarea class="form-control" id="message" rows="4" placeholder="Viết lời nhắn..."></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Gửi</button>
            </form>
        </div>
        <div class="col-md-6">
            <h5>Thông tin liên hệ</h5>
            <p><strong>Địa chỉ:</strong> 122/32 Vĩnh Tuy, Hà Nội</p>
            <p><strong>Điện thoại:</strong> 0336428586</p>
            <p><strong>Email:</strong> support@shopkien.com</p>
            <p><strong>Thời gian làm việc:</strong> 8h00 - 20h00 (T2 - CN)</p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
