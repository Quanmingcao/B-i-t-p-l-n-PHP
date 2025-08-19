<h2>Chỉnh sửa hồ sơ</h2>
<form action="index.php?action=update_profile" method="POST" enctype="multipart/form-data">
    <div>
        <label>Tên người dùng:</label>
        <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>">
    </div>
    <div>
        <label>Ảnh đại diện:</label>
        <input type="file" name="avatar">
        <?php if (!empty($user['avatar'])): ?>
            <img src="<?= htmlspecialchars($user['avatar']) ?>" alt="Avatar" width="80">
        <?php endif; ?>
    </div>
    <button type="submit">Cập nhật</button>
</form>