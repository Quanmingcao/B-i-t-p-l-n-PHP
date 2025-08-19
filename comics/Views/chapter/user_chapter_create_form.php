<?php
// expects $comics (array of comics owned by current user)
?>
<h2>Tạo chapter mới</h2>
<?php if (!empty($_SESSION['flash'])): ?>
    <div class="alert alert-info"><?php echo htmlspecialchars($_SESSION['flash']);
                                    unset($_SESSION['flash']); ?></div>
<?php endif; ?>

<form method="POST" action="index.php?action=user_chapter_create">
    <div>
        <label>Chọn truyện:</label>
        <select name="comic_id" required>
            <option value="">-- Chọn truyện --</option>
            <?php foreach ($comics as $c): ?>
                <option value="<?= intval($c['comic_id']) ?>">
                    <?= htmlspecialchars($c['title'] ?? $c['name'] ?? 'Untitled') ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div>
        <label>Số chương (chapter number):</label>
        <input type="text" name="chapter_number" required>
    </div>

    <div>
        <label>Tiêu đề:</label>
        <input type="text" name="title" required>
    </div>

    <div style="margin-top:8px;">
        <button type="submit" class="btn btn-primary">Tạo chapter</button>
    </div>
</form>



// === FILE: views/chapter/chapter_edit_images_user.php ===
<?php
// expects $chapter, $images
?>
<h2>Quản lý ảnh chương (user): <?= htmlspecialchars($chapter['title']) ?></h2>
<?php if (!empty($_SESSION['flash'])): ?>
    <div class="alert alert-info"><?php echo htmlspecialchars($_SESSION['flash']);
                                    unset($_SESSION['flash']); ?></div>
<?php endif; ?>

<div class="controls">
    <a href="index.php?action=chapter_index&comic_id=<?= urlencode($chapter['comic_id']) ?>" class="btn btn-secondary">⬅
        Quay lại danh sách chương</a>

    <a href="index.php?action=user_chapter_delete_all_images&chapter_id=<?= urlencode($chapter['chapter_id']) ?>"
        class="btn btn-danger" onclick="return confirm('Bạn có chắc muốn xóa TẤT CẢ ảnh của chương này không?');">🗑️
        Xóa tất cả ảnh</a>

    <form id="deleteMultipleForm" method="POST" action="index.php?action=user_chapter_delete_multiple_images"
        onsubmit="return confirm('Bạn có chắc muốn xóa các ảnh đã chọn không?');"
        style="margin-left:10px; display:inline-block;">
        <input type="hidden" name="chapter_id" value="<?= htmlspecialchars($chapter['chapter_id']) ?>">
        <button type="submit" class="btn btn-warning">🗑️ Xóa đã chọn</button>
    </form>

    <!-- Form upload nhiều ảnh -->
    <form method="POST" action="index.php?action=user_chapter_upload_images" enctype="multipart/form-data"
        style="margin-left:10px; display:inline-block;">
        <input type="hidden" name="chapter_id" value="<?= htmlspecialchars($chapter['chapter_id']) ?>">
        <input type="file" name="images[]" multiple accept="image/*">
        <button class="btn" type="submit">Tải lên</button>
    </form>
</div>

<div class="images-grid">
    <?php foreach ($images as $img): ?>
        <?php
        $imgPath = $img['image_path'];
        if (strpos($imgPath, 'uploads/') === 0) {
            $webPath = $imgPath;
        } else {
            $webPath = str_replace($_SERVER['DOCUMENT_ROOT'], '', $imgPath);
            $webPath = str_replace('\\', '/', $webPath);
        }
        ?>
        <div class="img-card">
            <div style="text-align:center;">
                <img src="<?= htmlspecialchars($webPath) ?>" alt="Trang <?= htmlspecialchars($img['order_index']) ?>">
            </div>

            <div class="meta">
                <div><strong>Trang <?= intval($img['order_index']) ?></strong></div>
                <div style="font-size:12px;color:#666;">ID: <?= intval($img['image_id']) ?></div>
            </div>

            <div style="margin:5px 0;">
                <label>
                    <input type="checkbox" name="selected_ids[]" value="<?= intval($img['image_id']) ?>"
                        form="deleteMultipleForm">
                    Chọn xóa
                </label>
            </div>

            <form action="index.php?action=user_chapter_update_image" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="image_id" value="<?= htmlspecialchars($img['image_id']) ?>">
                <input type="hidden" name="chapter_id" value="<?= htmlspecialchars($chapter['chapter_id']) ?>">

                <div style="margin-top:8px; display:flex; gap:8px; align-items:center;">
                    <label style="font-size:13px;">Thứ tự</label>
                    <input type="number" name="order_index" value="<?= htmlspecialchars($img['order_index']) ?>" required>
                </div>

                <div style="margin-top:8px;">
                    <label style="font-size:13px;">Thay ảnh</label>
                    <input type="file" name="new_image" accept="image/*">
                </div>

                <div class="card-actions" style="margin-top:10px;">
                    <button type="submit" class="update">Cập nhật</button>
                    <a class="delete"
                        href="index.php?action=user_chapter_delete_image&image_id=<?= urlencode($img['image_id']) ?>&chapter_id=<?= urlencode($chapter['chapter_id']) ?>"
                        onclick="return confirm('Xóa ảnh này?')">Xóa</a>
                </div>
            </form>
        </div>
    <?php endforeach; ?>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectAllBtn = document.createElement('button');
        selectAllBtn.type = 'button';
        selectAllBtn.textContent = 'Chọn tất cả';
        selectAllBtn.className = 'btn btn-secondary';
        selectAllBtn.style.marginLeft = '8px';
        const controls = document.querySelector('.controls');
        controls.appendChild(selectAllBtn);

        let allSelected = false;
        selectAllBtn.addEventListener('click', function() {
            const checkboxes = document.querySelectorAll('input[type="checkbox"][name="selected_ids[]"]');
            allSelected = !allSelected;
            checkboxes.forEach(cb => cb.checked = allSelected);
            selectAllBtn.textContent = allSelected ? 'Bỏ chọn tất cả' : 'Chọn tất cả';
        });
    });
</script>