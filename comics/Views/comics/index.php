<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý truyện</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff;
            margin: 0;
            padding: 20px;
            color: #333;
        }

        h1 {
            text-align: center;
            margin-bottom: 25px;
            color: #4b227c;
        }

        .comic-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            background: #fff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            border-radius: 8px;
            overflow: hidden;
        }

        .comic-table thead {
            background: #4b227c;
            color: #fff;
        }

        .comic-table th,
        .comic-table td {
            padding: 12px 16px;
            border-bottom: 1px solid #eee;
            text-align: center;
        }

        .comic-table tbody tr:hover {
            background: #f9f9f9;
        }

        .comic-table img {
            width: 70px;
            height: 100px;
            object-fit: cover;
            border-radius: 6px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        }

        /* Buttons */
        .btn {
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            color: #fff;
            transition: 0.2s;
            margin: 2px;
            display: inline-block;
        }

        .btn-edit {
            background: #f39c12;
        }

        .btn-edit:hover {
            background: #e67e22;
        }

        .btn-delete {
            background: #e74c3c;
        }

        .btn-delete:hover {
            background: #c0392b;
        }

        .btn-create {
            background: #4b227c;
            padding: 10px 16px;
            margin-top: 15px;
            display: inline-block;
        }

        .btn-create:hover {
            background: #3a1a61;
        }

        .actions {
            display: flex;
            justify-content: center;
        }

        .top-action {
            text-align: right;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>
    <h1>Quản lý truyện</h1>

    <?php if (isset($error)) echo "<p style='color: red; text-align:center;'>$error</p>"; ?>

    <div class="top-action">
        <a href="index.php?action=comic_create" class="btn btn-create">Thêm truyện mới</a>
    </div>

    <table class="comic-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Ảnh bìa</th>
                <th>Tiêu đề</th>
                <th>Mô tả</th>
                <th>Thể loại</th>
                <th>Tác giả</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($comics as $comic): ?>
                <tr>
                    <td><?= htmlspecialchars($comic['comic_id']); ?></td>
                    <td>
                        <img src="<?= htmlspecialchars($comic['cover_image'] ?? 'uploads/cover_images/default.jpg'); ?>"
                            alt="<?= htmlspecialchars($comic['title']); ?>">
                    </td>
                    <td><?= htmlspecialchars($comic['title']); ?></td>
                    <td><?= htmlspecialchars($comic['description']); ?></td>
                    <td><?= htmlspecialchars($comic['genre_id'] ?? 'Chưa có'); ?></td>
                    <td><?= htmlspecialchars($comic['author_id'] ?? 'Chưa có'); ?></td>
                    <td>
                        <div class="actions">
                            <a href="index.php?action=comic_edit&id=<?= $comic['comic_id']; ?>" class="btn btn-edit">Sửa</a>
                            <a href="index.php?action=comic_delete&id=<?= $comic['comic_id']; ?>"
                                onclick="return confirm('Bạn có chắc chắn muốn xóa?');" class="btn btn-delete">Xóa</a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>

</html>