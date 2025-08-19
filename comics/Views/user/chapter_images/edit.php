<?php
// assume $chapter and $images are provided by controller
?>
<h2>Quản lý ảnh cho chapter: <?= htmlspecialchars($chapter['title']) ?></h2>

<div class="controls">
    <a href="index.php?action=user_chapters_index&comic_id=<?= urlencode($chapter['comic_id']) ?>"
        class="btn btn-secondary">⬅
        Quay lại danh sách chương</a>
    <a href="index.php?action=user_chapter_images_upload_form&chapter_id=<?= urlencode($chapter['chapter_id']) ?>"
        class="btn btn-primary">Upload ảnh mới</a>
    <form action="index.php?action=user_chapter_images_delete_all&chapter_id=<?= urlencode($chapter['chapter_id']) ?>"
        method="post" onsubmit="return confirm('Bạn có chắc muốn xóa tất cả ảnh?');">
        <button type="submit" class="btn btn-danger">🗑️ Xóa tất cả</button>
    </form>
    <form id="deleteMultipleForm" action="index.php?action=user_chapter_images_delete_selected" method="post"
        onsubmit="return confirm('Bạn có chắc muốn xóa các ảnh đã chọn?');">
        <input type="hidden" name="chapter_id" value="<?= htmlspecialchars($chapter['chapter_id']) ?>">
        <button type="submit" class="btn btn-warning">🗑️ Xóa các ảnh đã chọn</button>
    </form>
</div>

<div class="images-grid">
    <?php if (empty($images)): ?>
        <p>Chưa có ảnh nào trong chapter này.</p>
    <?php else: ?>
        <?php foreach ($images as $img): ?>
            <?php
            // Xử lý đường dẫn ảnh giống admin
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
                    <img src="<?= htmlspecialchars($webPath) ?>"
                        alt="Trang <?= htmlspecialchars($img['order_index'] ?? 'N/A') ?>" style="height: 100px;">
                </div>
                <div class="meta">
                    <div><strong>Trang <?= intval($img['order_index'] ?? 0) ?></strong></div>
                    <div style="font-size:12px;color:#666;">ID: <?= intval($img['image_id']) ?></div>
                </div>
                <div style="margin:5px 0;">
                    <label>
                        <input type="checkbox" name="image_ids[]" value="<?= intval($img['image_id']) ?>"
                            form="deleteMultipleForm">
                        Chọn xóa
                    </label>
                </div>
                <form action="index.php?action=user_chapter_image_update&image_id=<?= urlencode($img['image_id']) ?>"
                    method="post" enctype="multipart/form-data">
                    <input type="hidden" name="chapter_id" value="<?= htmlspecialchars($chapter['chapter_id']) ?>">
                    <div style="margin-top:8px; display:flex; gap:8px; align-items:center;">
                        <label style="font-size:13px;">Thứ tự</label>
                        <input type="number" name="order_index" value="<?= htmlspecialchars($img['order_index'] ?? 0) ?>"
                            style="width: 70px;" required>
                    </div>
                    <div style="margin-top:8px;">
                        <label style="font-size:13px;">Thay ảnh</label>
                        <input type="file" name="new_image" accept="image/*">
                    </div>
                    <div class="card-actions" style="margin-top:10px;">
                        <button type="submit" class="update">Cập nhật</button>
                        <a href="index.php?action=user_chapter_image_delete&image_id=<?= urlencode($img['image_id']) ?>&chapter_id=<?= urlencode($chapter['chapter_id']) ?>"
                            class="delete" onclick="return confirm('Bạn có chắc muốn xóa ảnh này?');">Xóa</a>
                    </div>
                </form>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<style>
    /* Container */
    .controls {
        display: flex;
        gap: 10px;
        align-items: center;
        margin: 16px 0;
    }

    /* Buttons */
    .btn {
        display: inline-block;
        padding: 8px 12px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-primary {
        background: #3498db;
        color: #fff;
    }

    .btn-secondary {
        background: #ddd;
        color: #111;
    }

    .btn-danger {
        background: #e74c3c;
        color: #fff;
    }

    .btn-warning {
        background: #f39c12;
        color: #fff;
    }

    /* Grid: 5 columns desktop */
    .images-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 16px;
        margin-top: 10px;
    }

    /* Card for each image */
    .img-card {
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        padding: 10px;
        background: #fff;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    /* Image responsive inside card */
    .img-card img {
        width: 100%;
        height: 100px;
        object-fit: cover;
        border-radius: 6px;
    }

    /* Form fields layout inside card */
    .meta {
        display: flex;
        gap: 8px;
        align-items: center;
        justify-content: space-between;
    }

    .img-card label {
        font-size: 13px;
        color: #333;
    }

    .img-card input[type="number"] {
        width: 70px;
        padding: 6px;
        border-radius: 6px;
        border: 1px solid #ccc;
    }

    /* Action buttons inside card */
    .card-actions {
        display: flex;
        gap: 8px;
        margin-top: 6px;
        justify-content: flex-end;
    }

    .card-actions button,
    .card-actions a {
        padding: 6px 10px;
        border-radius: 6px;
        text-decoration: none;
        border: none;
        cursor: pointer;
    }

    .card-actions .update {
        background: #2ecc71;
        color: #fff;
    }

    .card-actions .delete {
        background: #e74c3c;
        color: #fff;
    }

    /* Responsive breakpoints */
    @media (max-width: 1200px) {
        .images-grid {
            grid-template-columns: repeat(4, 1fr);
        }
    }

    @media (max-width: 1000px) {
        .images-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media (max-width: 700px) {
        .images-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 420px) {
        .images-grid {
            grid-template-columns: 1fr;
        }
    }
</style>