<h2 style="text-align:center; margin-bottom:20px; color:#6a1b9a;">✏️ Tạo truyện mới</h2>

<div class="form-container">
    <form action="index.php?action=user_comics_store" method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label>Tiêu đề</label>
            <input type="text" name="title" required>
        </div>

        <div class="form-group">
            <label>Mô tả</label>
            <textarea name="description" rows="4"></textarea>
        </div>

        <div class="form-group">
            <label>Thể loại</label>
            <select name="genre_id">
                <?php foreach ($genres as $genre): ?>
                    <option value="<?= $genre['id'] ?>"><?= htmlspecialchars($genre['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Tác giả (chọn có sẵn)</label>
            <select name="author_id">
                <option value="">-- Chọn tác giả --</option>
                <?php foreach ($authors as $author): ?>
                    <option value="<?= $author['id'] ?>"><?= htmlspecialchars($author['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-divider"></div>

        <div class="form-group">
            <label>Hoặc nhập tác giả mới</label>
            <input type="text" name="new_author" placeholder="Tên tác giả mới">
        </div>

        <div class="form-group">
            <label>Ảnh bìa</label>
            <input type="file" name="cover_image" accept="image/*">
        </div>

        <button type="submit" class="btn-primary">🚀 Tạo truyện</button>
    </form>
</div>

<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #f8f9fa;
    }

    .form-container {
        max-width: 700px;
        margin: 0 auto;
        padding: 25px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-divider {
        border-top: 1px solid #eee;
        margin: 20px 0;
    }

    label {
        font-weight: 600;
        display: block;
        margin-bottom: 6px;
        color: #333;
    }

    input[type="text"],
    textarea,
    select,
    input[type="file"] {
        width: 100%;
        padding: 10px 12px;
        border-radius: 8px;
        border: 1px solid #ccc;
        font-size: 15px;
        transition: 0.3s;
    }

    input[type="text"]:focus,
    textarea:focus,
    select:focus {
        border-color: #6a1b9a;
        box-shadow: 0 0 6px rgba(142, 36, 170, 0.3);
        outline: none;
    }

    textarea {
        resize: vertical;
    }

    .btn-primary {
        background: linear-gradient(135deg, #8e24aa, #6a1b9a);
        border: none;
        border-radius: 8px;
        padding: 10px 16px;
        font-size: 16px;
        color: white;
        cursor: pointer;
        transition: 0.3s;
        width: 100%;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #6a1b9a, #4a148c);
        transform: translateY(-2px);
    }
</style>