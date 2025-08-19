<h2 class="form-title">✏️ Sửa truyện: <?= htmlspecialchars($comic['title']) ?></h2>

<form action="index.php?action=user_comics_update&id=<?= $comic['comic_id'] ?>" method="POST"
    enctype="multipart/form-data" class="comic-form">
    <label>Tiêu đề
        <input type="text" name="title" value="<?= htmlspecialchars($comic['title']) ?>" required>
    </label>

    <label>Mô tả
        <textarea name="description" required><?= htmlspecialchars($comic['description']) ?></textarea>
    </label>

    <label>Thể loại
        <select name="genre_id" required>
            <?php foreach ($genres as $g): ?>
                <option value="<?= $g['id'] ?>" <?= $g['id'] == $comic['genre_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($g['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>Tác giả
        <select name="author_id" required>
            <?php foreach ($authors as $a): ?>
                <option value="<?= $a['id'] ?>" <?= $a['id'] == $comic['author_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($a['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>Ảnh bìa hiện tại
        <?php if ($comic['cover_image']): ?>
            <img src="<?= $comic['cover_image'] ?>" class="cover-img">
        <?php else: ?>
            <p class="no-cover">Chưa có ảnh</p>
        <?php endif; ?>
    </label>

    <label>Thay ảnh bìa
        <input type="file" name="cover_image" accept="image/*">
    </label>

    <button type="submit" class="btn">💾 Cập nhật</button>
</form>

<style>
    body {
        background-color: #f9f9fc;
        font-family: 'Segoe UI', sans-serif;
        color: #333;
    }

    .form-title {
        text-align: center;
        font-size: 24px;
        margin: 30px 0 20px;
        color: #6a1b9a;
    }

    .comic-form {
        max-width: 500px;
        margin: 0 auto;
        background: #fff;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    label {
        display: block;
        margin-top: 15px;
        font-weight: bold;
        color: #4b227c;
    }

    input,
    textarea,
    select {
        width: 100%;
        padding: 8px;
        margin-top: 6px;
        border: 1px solid #ccc;
        border-radius: 6px;
        background-color: #fdfdfd;
        transition: border-color 0.3s;
    }

    input:focus,
    textarea:focus,
    select:focus {
        border-color: #6a1b9a;
        outline: none;
    }

    textarea {
        resize: vertical;
        min-height: 80px;
    }

    .btn {
        margin-top: 20px;
        padding: 10px 16px;
        background: #6a1b9a;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: bold;
        width: 100%;
        transition: background-color 0.3s;
    }

    .btn:hover {
        background: #4a148c;
    }

    .cover-img {
        width: 120px;
        height: auto;
        margin-top: 8px;
        border-radius: 6px;
        border: 1px solid #ddd;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
    }

    .no-cover {
        margin-top: 6px;
        font-style: italic;
        color: #888;
    }
</style>