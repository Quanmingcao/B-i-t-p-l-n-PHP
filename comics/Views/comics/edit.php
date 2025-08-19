<?php if (!$comic) {
    echo "<p>Truyện không tồn tại</p>";
    return;
} ?>

<h1 class="form-title">✏️ Sửa truyện</h1>

<?php if (isset($error)): ?>
    <p class="error-msg"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form class="comic-form" method="POST"
    action="index.php?action=comic_update&id=<?= htmlspecialchars($comic['comic_id']); ?>"
    enctype="multipart/form-data">
    <div class="form-group">
        <label>Tiêu đề:</label>
        <input type="text" name="title" value="<?= htmlspecialchars($comic['title'] ?? ''); ?>" required>
    </div>

    <div class="form-group">
        <label>Mô tả:</label>
        <textarea name="description" required><?= htmlspecialchars($comic['description'] ?? ''); ?></textarea>
    </div>

    <div class="form-group">
        <label>Ảnh bìa hiện tại:</label>
        <div class="cover-preview">
            <img src="<?= htmlspecialchars($comic['cover_image'] ?? 'uploads/cover_images/default.jpg'); ?>"
                alt="Bìa truyện" width="120">
        </div>
        <input type="file" name="cover_image" accept="image/*">
    </div>

    <div class="form-group">
        <label>Thể loại:</label>
        <select name="genre_id" required>
            <option value="">-- Chọn thể loại --</option>
            <?php foreach ($genres as $genre): ?>
                <option value="<?= htmlspecialchars($genre['id']); ?>"
                    <?= ($comic['genre_id'] == $genre['id']) ? 'selected' : ''; ?>>
                    <?= htmlspecialchars($genre['name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label>Tác giả:</label>
        <select name="author_id" required>
            <option value="">-- Chọn tác giả --</option>
            <?php foreach ($authors as $author): ?>
                <option value="<?= htmlspecialchars($author['id']); ?>"
                    <?= ($comic['author_id'] == $author['id']) ? 'selected' : ''; ?>>
                    <?= htmlspecialchars($author['name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <button type="submit" class="btn-submit">💾 Cập nhật</button>
</form>

<style>
    .form-title {
        text-align: center;
        color: #2c3e50;
        margin-bottom: 20px;
    }

    .error-msg {
        color: red;
        font-weight: bold;
        margin-bottom: 15px;
        text-align: center;
    }

    .comic-form {
        max-width: 600px;
        margin: auto;
        background: #fff;
        padding: 20px 25px;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        font-family: Arial, sans-serif;
    }

    .form-group {
        margin-bottom: 15px;
    }

    .form-group label {
        font-weight: bold;
        display: block;
        margin-bottom: 6px;
        color: #34495e;
    }

    .comic-form input[type="text"],
    .comic-form textarea,
    .comic-form select,
    .comic-form input[type="file"] {
        width: 100%;
        padding: 8px 10px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 14px;
        box-sizing: border-box;
    }

    .comic-form textarea {
        min-height: 100px;
        resize: vertical;
    }

    .cover-preview img {
        display: block;
        margin-bottom: 8px;
        border-radius: 4px;
        border: 1px solid #ddd;
    }

    .btn-submit {
        display: block;
        width: 100%;
        padding: 10px;
        font-size: 16px;
        background: #3498db;
        border: none;
        border-radius: 6px;
        color: white;
        font-weight: bold;
        cursor: pointer;
        transition: background 0.2s;
    }

    .btn-submit:hover {
        background: #2980b9;
    }
</style>