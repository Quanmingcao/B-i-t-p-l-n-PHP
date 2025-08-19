<h2 style="text-align:center; margin-bottom:20px; color:#6a1b9a;">📚 Danh sách truyện của bạn</h2>

<div class="top-action">
    <a href="index.php?action=user_comics_create" class="btn btn-primary">+ Tạo truyện mới</a>
</div>

<div class="table-container">
    <table class="comic-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tiêu đề</th>
                <th>Ảnh bìa</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($comics as $comic): ?>
                <tr>
                    <td><?= $comic['comic_id'] ?></td>
                    <td><?= htmlspecialchars($comic['title']) ?></td>
                    <td>
                        <?php if ($comic['cover_image']): ?>
                            <img src="<?= $comic['cover_image'] ?>" alt="" class="cover-img">
                        <?php else: ?>
                            <span class="no-cover">Không có</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="index.php?action=user_comics_edit&id=<?= $comic['comic_id'] ?>" class="btn btn-warning">✏️
                            Sửa</a>
                        <a href="index.php?action=user_chapters_index&comic_id=<?= $comic['comic_id'] ?>"
                            class="btn btn-info">📖 Chapter</a>
                        <a href="index.php?action=user_comics_delete&id=<?= $comic['comic_id'] ?>" class="btn btn-danger"
                            onclick="return confirm('Bạn có chắc muốn xóa truyện này không?');">🗑 Xóa</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #f8f9fa;
        margin: 0;
        padding: 20px;
    }

    h2 {
        font-weight: bold;
    }

    .top-action {
        text-align: right;
        margin-bottom: 15px;
    }

    .table-container {
        background: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .comic-table {
        width: 100%;
        border-collapse: collapse;
    }

    .comic-table th,
    .comic-table td {
        padding: 12px;
        text-align: center;
        border-bottom: 1px solid #eee;
    }

    .comic-table th {
        background: #6a1b9a;
        color: white;
        font-weight: 600;
    }

    .comic-table tr:hover {
        background: #f3e5f5;
    }

    .cover-img {
        height: 60px;
        border-radius: 6px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    }

    .no-cover {
        font-size: 13px;
        color: #888;
        font-style: italic;
    }

    .btn {
        display: inline-block;
        padding: 6px 12px;
        margin: 2px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        transition: 0.2s;
    }

    .btn-primary {
        background: #6a1b9a;
        color: white;
    }

    .btn-primary:hover {
        background: #4a148c;
    }

    .btn-warning {
        background: #f39c12;
        color: white;
    }

    .btn-warning:hover {
        background: #d68910;
    }

    .btn-info {
        background: #3498db;
        color: white;
    }

    .btn-info:hover {
        background: #2c80b4;
    }

    .btn-danger {
        background: #e74c3c;
        color: white;
    }

    .btn-danger:hover {
        background: #c0392b;
    }
</style>