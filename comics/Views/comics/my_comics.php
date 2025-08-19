<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Truyện của tôi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        h2 {
            color: #333;
        }

        ul {
            list-style-type: none;
            padding-left: 0;
        }

        li {
            padding: 8px 0;
            border-bottom: 1px solid #eee;
            font-size: 16px;
            color: #0077cc;
        }

        .empty {
            font-style: italic;
            color: #888;
        }
    </style>
</head>

<body>
    <h2>📚 Danh sách truyện của bạn</h2>

    <?php if (empty($comics)): ?>
        <p class="empty">Bạn chưa có truyện nào.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($comics as $comic): ?>
                <li><?= htmlspecialchars($comic['title']) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</body>

</html>