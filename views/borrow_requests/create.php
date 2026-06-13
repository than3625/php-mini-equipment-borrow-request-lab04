<h1>Form đăng ký mượn thiết bị</h1>
<p>Form này submit đến <strong>POST/borrow-requests</strong>.</p>

<?php if (!empty($errors['_global'])): ?>
    <div class="alert error">
        <?= h($errors['_global']) ?>
    </div>
<?php endif; ?>

<form method="POST" action="/borrow-requests" class="card">
    <div class="form-group">
        <label>Họ và tên:</label>
        <input name="name" value="<?= h($old['name'] ?? '') ?>">
        <?php if (!empty($errors['name'])): ?>
            <div class="error-text"><?= h($errors['name']) ?></div>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label>Email:</label>
        <input name="email" type="email" value="<?= h($old['email'] ?? '') ?>">
        <?php if (!empty($errors['email'])): ?>
            <div class="error-text"><?= h($errors['email']) ?></div>
        <?php endif; ?>
    </div>

        <div class="form-group">
        <label>Số điện thoại:</label>
        <input name="phone" value="<?= h($old['phone'] ?? '') ?>">
        <?php if (!empty($errors['phone'])): ?>
            <div class="error-text"><?= h($errors['phone']) ?></div>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label>Thiết bị cần mượn:</label>
        <select name="device">
            <option value="">-- Chọn thiết bị --</option>
            <option value="laptop" <?= (($old['device'] ?? '') === 'laptop') ? 'selected' : '' ?>>Laptop Dell XPS 13 Plus</option>
            <option value="projector" <?= (($old['device'] ?? '') === 'projector') ? 'selected' : '' ?>>Máy chiếu Sony VPL-EX435</option>
            <option value="camera" <?= (($old['device'] ?? '') === 'camera') ? 'selected' : '' ?>>Webcam Logitech Brio 4K</option>
            <option value="microphone" <?= (($old['device'] ?? '') === 'microphone') ? 'selected' : '' ?>>Microphone</option>
        </select>
        <?php if (!empty($errors['device'])): ?>
            <div class="error-text"><?= h($errors['device']) ?></div>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label>Ngày mượn thiết bị:</label>
        <input type="date" name="borrow_date" value="<?= h($old['borrow_date'] ?? '') ?>">
        <?php if (!empty($errors['borrow_date'])): ?>
            <div class="error-text"><?= h($errors['borrow_date']) ?></div>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label>Ngày dự kiến trả:</label>
        <input type="date" name="return_date" value="<?= h($old['return_date'] ?? '') ?>">
        <?php if (!empty($errors['return_date'])): ?>
            <div class="error-text"><?= h($errors['return_date']) ?></div>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label>Lý do mượn thiết bị:</label>
        <textarea name="reason"><?= h($old['reason'] ?? '') ?></textarea>
        <?php if (!empty($errors['reason'])): ?>
            <div class="error-text"><?= h($errors['reason']) ?></div>
        <?php endif; ?>
    </div>

    <div class="honeypot">
        <label>Website</label>
        <input name="website" tabindex="-1" autocomplete="off">
    </div>

    <button class="btn primary" type="submit">Gửi yêu cầu mượn</button>
    <a class="btn secondary" href="/borrow-requests">Quay lại</a>
</form>