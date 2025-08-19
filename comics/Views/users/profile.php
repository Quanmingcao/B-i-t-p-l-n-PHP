<?php
// $user có từ $this->userModel->findById(...)
// BASE_URL đã khai báo trong config
$avatar = $user['avatar'] ?? null;
$avatarUrl = $avatar
    ? BASE_URL . '/public/uploads/avatars/' . $avatar
    : BASE_URL . '/public/uploads/avatars/default.png';
?>

<style>
    .profile-page {
        max-width: 600px;
        margin: 30px auto;
        padding: 20px;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        font-family: Arial, sans-serif;
    }

    .profile-page h2 {
        text-align: center;
        margin-bottom: 20px;
    }

    .form-row {
        margin-bottom: 15px;
    }

    .form-row label {
        display: block;
        font-weight: bold;
        margin-bottom: 5px;
    }

    .form-row input[type="text"],
    .form-row input[type="email"],
    .form-row input[type="password"],
    .form-row input[type="file"] {
        width: 100%;
        padding: 8px;
        border-radius: 6px;
        border: 1px solid #ccc;
    }

    .avatar-preview {
        margin-bottom: 10px;
        text-align: center;
    }

    .avatar-preview img {
        max-width: 160px;
        border-radius: 8px;
    }

    button,
    .btn {
        padding: 10px 16px;
        border: none;
        border-radius: 6px;
        background: #007BFF;
        color: white;
        cursor: pointer;
    }

    button:hover,
    .btn:hover {
        background: #0056b3;
    }

    .toggle-btn {
        background: #28a745;
        margin-bottom: 10px;
    }

    .toggle-btn:hover {
        background: #1e7e34;
    }

    .password-section {
        display: none;
        border-top: 1px solid #ddd;
        padding-top: 15px;
    }

    .alert {
        padding: 10px;
        margin-bottom: 15px;
        border-radius: 6px;
    }

    .alert-success {
        background: #d4edda;
        color: #155724;
    }

    .alert-danger {
        background: #f8d7da;
        color: #721c24;
    }
</style>

<div class="profile-page">
    <h2>Hồ sơ cá nhân</h2>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form action="index.php?action=profile_update" method="post" enctype="multipart/form-data">
        <div class="form-row">
            <label>Ảnh đại diện</label>
            <div class="avatar-preview">
                <img id="avatarPreview" src="<?= htmlspecialchars($avatarUrl) ?>" alt="Avatar">
            </div>
            <input type="file" name="avatar" accept="image/*" onchange="previewAvatar(event)">
        </div>

        <div class="form-row">
            <label>Tên đăng nhập</label>
            <input type="text" name="username" value="<?= htmlspecialchars($user['username'] ?? '') ?>" required>
        </div>

        <div class="form-row">
            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>
        </div>

        <button type="button" class="btn toggle-btn" onclick="togglePasswordSection()">Đổi mật khẩu</button>

        <div class="password-section" id="passwordSection">
            <div class="form-row">
                <label>Mật khẩu mới</label>
                <input type="password" name="new_password" placeholder="Mật khẩu mới">
            </div>

            <div class="form-row">
                <label>Xác nhận mật khẩu mới</label>
                <input type="password" name="confirm_password" placeholder="Xác nhận mật khẩu">
            </div>
        </div>

        <div class="form-row" style="text-align:center;margin-top:15px;">
            <button type="submit">Lưu thay đổi</button>
        </div>
    </form>
</div>

<script>
    function togglePasswordSection() {
        const section = document.getElementById('passwordSection');
        section.style.display = section.style.display === 'block' ? 'none' : 'block';
    }

    function previewAvatar(event) {
        const reader = new FileReader();
        reader.onload = function() {
            document.getElementById('avatarPreview').src = reader.result;
        };
        reader.readAsDataURL(event.target.files[0]);
    }
</script>