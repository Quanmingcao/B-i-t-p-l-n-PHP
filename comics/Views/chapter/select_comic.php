<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? htmlspecialchars($title) : 'Danh sách truyện' ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 20px;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }

        /* Grid container */
        .comic-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
        }

        /* Comic Card */
        .comic-card {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: transform .2s, box-shadow .2s;
            display: flex;
            flex-direction: column;
        }

        .comic-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        .comic-card img {
            width: 100%;
            height: 260px;
            object-fit: cover;
        }

        .comic-content {
            padding: 15px;
            text-align: center;
            flex-grow: 1;
        }

        .comic-content h3 {
            margin: 10px 0 5px;
            font-size: 18px;
            color: #222;
        }

        .comic-content p {
            margin: 5px 0;
            font-size: 14px;
            color: #666;
        }

        .comic-actions {
            display: flex;
            justify-content: space-around;
            padding: 12px;
            background-color: #fafafa;
            border-top: 1px solid #eee;
        }

        .comic-actions a {
            text-decoration: none;
            font-size: 14px;
            padding: 6px 10px;
            border-radius: 6px;
            transition: 0.2s;
        }

        .btn-add {
            background-color: #28a745;
            color: #fff;
        }

        .btn-add:hover {
            background-color: #218838;
        }

        .btn-list {
            background-color: #007bff;
            color: #fff;
        }

        .btn-list:hover {
            background-color: #0069d9;
        }

        /* Responsive */
        @media (max-width: 600px) {
            .comic-card img {
                height: 200px;
            }
        }
    </style>
</head>

<body>
    <h2>📚 Danh sách truyện</h2>

    <div class="comic-grid">
        <?php foreach ($comics as $comic): ?>
            <div class="comic-card">
                <a href="index.php?action=comic_detail&id=<?= (int)$comic['comic_id'] ?>">
                    <img src="<?= htmlspecialchars($comic['cover_image'] ?? 'public/uploads/default-cover.png') ?>"
                        alt="<?= htmlspecialchars($comic['title']) ?>">
                </a>
                <div class="comic-content">
                    <h3><?= htmlspecialchars($comic['title']) ?></h3>
                    <p>✍ <?= htmlspecialchars($comic['author_name'] ?? 'Không có tác giả') ?></p>
                </div>
                <div class="comic-actions">
                    <a class="btn-add" href="index.php?action=chapter_create_form&comic_id=<?= $comic['comic_id'] ?>">➕ Thêm
                        chương</a>
                    <a class="btn-list" href="index.php?action=chapter_index&comic_id=<?= $comic['comic_id'] ?>">📄 Danh
                        sách</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</body>

</html>