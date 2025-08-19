<h2>Danh sách chương của truyện: <?= htmlspecialchars($comic['title']) ?></h2>

<style>
    body {
        font-family: Arial, sans-serif;
        background: #fff;
        color: #333;
    }

    h2 {
        text-align: center;
        margin: 20px 0;
        color: #4b227c;
    }

    .flash {
        text-align: center;
        color: green;
        margin-bottom: 15px;
        font-weight: bold;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
        background: #fff;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
    }

    thead {
        background: #4b227c;
        color: #fff;
    }

    th,
    td {
        padding: 12px;
        text-align: center;
        border-bottom: 1px solid #ddd;
    }

    tr:hover {
        background: #f9f7ff;
    }

    .btn {
        display: inline-block;
        padding: 6px 12px;
        margin: 2px;
        background: #4b227c;
        color: #fff;
        text-decoration: none;
        border-radius: 5px;
        font-size: 14px;
        transition: background 0.2s;
    }

    .btn:hover {
        background: #371a5e;
    }

    form {
        margin-top: 8px;
    }

    form input[type="file"] {
        display: block;
        margin: 5px auto;
    }

    form button {
        display: block;
        margin: 5px auto;
        padding: 6px 12px;
        background: #4b227c;
        color: #fff;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 14px;
    }

    form button:hover {
        background: #371a5e;
    }
</style>

<?php if (!empty($_SESSION['flash'])): ?>
    <div class="flash">
        <?= $_SESSION['flash'];
        unset($_SESSION['flash']); ?>
    </div>
<?php endif; ?>

<table>
    <thead>
        <tr>
            <th>Số chương</th>
            <th>Tiêu đề</th>
            <th>Ngày tạo</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($chapters as $chapter): ?>
            <tr>
                <td><?= htmlspecialchars($chapter['chapter_number']) ?></td>
                <td><?= htmlspecialchars($chapter['title']) ?></td>
                <td><?= htmlspecialchars($chapter['created_at']) ?></td>
                <td>
                    <a href="index.php?action=chapter_view&chapter_id=<?= $chapter['chapter_id'] ?>" class="btn">Xem ảnh</a>
                    <a href="index.php?action=chapter_upload_form&chapter_id=<?= $chapter['chapter_id'] ?>" class="btn">Thêm
                        ảnh</a>
                    <a href="index.php?action=chapter_edit_images&chapter_id=<?= $chapter['chapter_id'] ?>"
                        class="btn">Chỉnh sửa ảnh</a>
                    <a href="index.php?action=chapter_edit&chapter_id=<?= $chapter['chapter_id'] ?>" class="btn">Sửa</a>
                    |
                    <a href="index.php?action=chapter_delete&chapter_id=<?= $chapter['chapter_id'] ?>&comic_id=<?= $comic['comic_id'] ?>"
                        onclick="return confirm('Bạn có chắc muốn xóa chương này?')" class="btn">Xóa</a>

                    <!-- Form upload ZIP ngay trong bảng -->
                    <form action="index.php?route=chapter_zip/processUpload&id=<?= (int)$chapter['chapter_id'] ?>"
                        method="post" enctype="multipart/form-data">
                        <input type="file" name="zip_file" accept=".zip,.cbz" required>
                        <button type="submit">Upload ZIP</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>