<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? htmlspecialchars($title) : 'Danh sách truyện' ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 20px;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }

        /* Container grid */
        .comic-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 20px;
        }

        /* Mỗi card truyện */
        .comic-card {
            background-color: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s, box-shadow 0.2s;
            text-align: center;
        }

        .comic-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
        }

        .comic-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            display: block;
        }

        .comic-card h3 {
            margin: 10px 0 5px 0;
            font-size: 16px;
            color: #333;
        }

        .comic-card p {
            margin: 5px 0;
            font-size: 14px;
            color: #666;
        }

        /* Pagination */
        .pagination {
            margin-top: 30px;
            text-align: center;
        }

        .pagination a,
        .pagination strong {
            display: inline-block;
            margin: 0 5px;
            padding: 8px 12px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.2s;
        }

        .pagination a {
            background-color: #eee;
            color: #333;
        }

        .pagination a:hover {
            background-color: #ddd;
        }

        .pagination strong {
            background-color: #333;
            color: #fff;
        }

        /* Responsive */
        @media (max-width: 500px) {
            .comic-card img {
                height: 200px;
            }
        }
    </style>
</head>

<body>


    <h1><?= isset($title) ? htmlspecialchars($title) : 'Danh sách truyện' ?></h1>

    <div class="comic-grid">
        <?php foreach ($comics as $comic): ?>
            <div class="comic-card">
                <a href="index.php?action=comic_detail&id=<?= (int)$comic['comic_id'] ?>">
                    <img src="<?= htmlspecialchars($comic['cover_image'] ?? 'public/uploads/default-cover.png') ?>"
                        alt="<?= htmlspecialchars($comic['title']) ?>">
                    <h3><?= htmlspecialchars($comic['title']) ?></h3>
                </a>
                <p>Lượt xem: <?= (int)($comic['view_count'] ?? 0) ?></p>
                <p>Lượt tải: <?= (int)($comic['download_count'] ?? 0) ?></p>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Pagination -->
    <div class="pagination">
        <?php if ($page > 1): ?>
            <a href="index.php?action=explore&page=<?= $page - 1 ?>">⬅ Trang trước</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <?php if ($i == $page): ?>
                <strong><?= $i ?></strong>
            <?php else: ?>
                <a href="index.php?action=explore&page=<?= $i ?>"><?= $i ?></a>
            <?php endif; ?>
        <?php endfor; ?>

        <?php if ($page < $totalPages): ?>
            <a href="index.php?action=explore&page=<?= $page + 1 ?>">Trang sau ➡</a>
        <?php endif; ?>
    </div>
</body>

</html>