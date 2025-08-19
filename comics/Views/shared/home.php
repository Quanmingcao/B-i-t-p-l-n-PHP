<!DOCTYPE html>
<html lang="vi">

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

        .section-title {
            font-size: 20px;
            margin: 20px 0 10px 0;
            color: #333;
            border-bottom: 2px solid #ff6600;
            display: inline-block;
        }

        .comic-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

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

        .comic-info {
            display: flex;
            justify-content: space-around;
            padding: 8px 0 15px 0;
            border-top: 1px solid #eee;
            font-size: 14px;
            color: #666;
        }

        .comic-info span {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .comic-info svg {
            width: 16px;
            height: 16px;
            fill: #ff6600;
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

        @media (max-width: 500px) {
            .comic-card img {
                height: 200px;
            }
        }
    </style>
</head>

<body>
    <h1><?= isset($title) ? htmlspecialchars($title) : 'Danh sách truyện' ?></h1>

    <?php if (!isset($top5)) $top5 = []; ?>
    <?php if (!isset($otherComics)) $otherComics = []; ?>
    <!-- Top 5 truyện -->
    <div class="section-title">🔥 Top 5 truyện xem nhiều</div>
    <div class="comic-grid">
        <?php foreach ($top5 as $comic): ?>
            <div class="comic-card">
                <a href="index.php?action=comic_detail&id=<?= (int)$comic['comic_id'] ?>">
                    <img src="<?= htmlspecialchars($comic['cover_image'] ?? 'public/uploads/default-cover.png') ?>"
                        alt="<?= htmlspecialchars($comic['title']) ?>">
                    <h3><?= htmlspecialchars($comic['title']) ?></h3>
                </a>
                <div class="comic-info">
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path
                                d="M12 5c-7 0-11 7-11 7s4 7 11 7 11-7 11-7-4-7-11-7zm0 12a5 5 0 1 1 0-10 5 5 0 0 1 0 10z" />
                            <circle cx="12" cy="12" r="2.5" />
                        </svg>
                        <?= (int)($comic['view_count'] ?? 0) ?>
                    </span>
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M5 20h14v-2H5v2zm7-18L5.33 12h3.67v4h4v-4h3.67L12 2z" />
                        </svg>
                        <?= (int)($comic['download_count'] ?? 0) ?>
                    </span>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Các truyện còn lại -->
    <div class="section-title">📖 Các truyện khác</div>
    <div class="comic-grid">
        <?php foreach ($otherComics as $comic): ?>
            <div class="comic-card">
                <a href="index.php?action=comic_detail&id=<?= (int)$comic['comic_id'] ?>">
                    <img src="<?= htmlspecialchars($comic['cover_image'] ?? 'public/uploads/default-cover.png') ?>"
                        alt="<?= htmlspecialchars($comic['title']) ?>">
                    <h3><?= htmlspecialchars($comic['title']) ?></h3>
                </a>
                <div class="comic-info">
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path
                                d="M12 5c-7 0-11 7-11 7s4 7 11 7 11-7 11-7-4-7-11-7zm0 12a5 5 0 1 1 0-10 5 5 0 0 1 0 10z" />
                            <circle cx="12" cy="12" r="2.5" />
                        </svg>
                        <?= (int)($comic['view_count'] ?? 0) ?>
                    </span>
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M5 20h14v-2H5v2zm7-18L5.33 12h3.67v4h4v-4h3.67L12 2z" />
                        </svg>
                        <?= (int)($comic['download_count'] ?? 0) ?>
                    </span>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Pagination -->
    <div class="pagination">
        <?php if (isset($page) && $page > 1): ?>
            <a href="index.php?action=explore&page=<?= $page - 1 ?>">⬅ Trang trước</a>
        <?php endif; ?>

        <?php if (isset($totalPages)): ?>
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <?php if ($i == $page): ?>
                    <strong><?= $i ?></strong>
                <?php else: ?>
                    <a href="index.php?action=explore&page=<?= $i ?>"><?= $i ?></a>
                <?php endif; ?>
            <?php endfor; ?>
        <?php endif; ?>

        <?php if (isset($page) && isset($totalPages) && $page < $totalPages): ?>
            <a href="index.php?action=explore&page=<?= $page + 1 ?>">Trang sau ➡</a>
        <?php endif; ?>
    </div>
</body>

</html>