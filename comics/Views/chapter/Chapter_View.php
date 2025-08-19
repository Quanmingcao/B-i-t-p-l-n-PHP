<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        .chapter-navigation {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 15px 0;
            padding: 10px;
            background: #f4f4f4;
            border-radius: 8px;
        }

        .chapter-navigation .nav-btn {
            padding: 8px 14px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            transition: 0.2s;
            font-size: 14px;
        }

        .chapter-navigation .nav-btn:hover {
            background: #0056b3;
        }

        .chapter-navigation .nav-disabled {
            padding: 8px 14px;
            background: #ccc;
            color: #666;
            border-radius: 6px;
            font-size: 14px;
            cursor: not-allowed;
        }

        .chapter-pages {
            margin: 20px 0;
            text-align: center;
        }

        .chapter-pages .page {
            margin-bottom: 20px;
        }

        .chapter-pages img {
            max-width: 800px;
            width: 100%;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }
    </style>

</head>

<body>

</body>

</html>
<?php
$seriesTitle = $series['title'] ?? 'Truyện';
$pages = $images ?? [];
?>

<h2 style="text-align:center; margin:20px 0;"><?= htmlspecialchars($chapter['title']) ?></h2>

<!-- Thanh điều hướng trên -->
<div class="chapter-navigation">
    <?php if (!empty($prevChapter)): ?>
        <a class="nav-btn" href="index.php?action=chapter_view&chapter_id=<?= $prevChapter['chapter_id'] ?>">⬅ Chương
            trước</a>
    <?php else: ?>
        <span class="nav-disabled">⬅ Chương trước</span>
    <?php endif; ?>

    <a class="nav-btn" href="index.php?action=comic_detail&id=<?= htmlspecialchars($chapter['comic_id']) ?>">📖 Về chi
        tiết truyện</a>

    <?php if (!empty($nextChapter)): ?>
        <a class="nav-btn" href="index.php?action=chapter_view&chapter_id=<?= $nextChapter['chapter_id'] ?>">Chương tiếp
            ➡</a>
    <?php else: ?>
        <span class="nav-disabled">Chương tiếp ➡</span>
    <?php endif; ?>
</div>

<!-- Nội dung trang -->
<div class="chapter-pages">
    <?php if (!empty($pages)): ?>
        <?php foreach ($pages as $p): ?>
            <div class="page">
                <img src="<?= htmlspecialchars($p['image_path']) ?>" alt="Trang <?= intval($p['order_index']) ?>">
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p class="no-page">Chưa có trang nào cho chương này.</p>
    <?php endif; ?>
</div>

<!-- Thanh điều hướng dưới -->
<div class="chapter-navigation">
    <?php if (!empty($prevChapter)): ?>
        <a class="nav-btn" href="index.php?action=chapter_view&chapter_id=<?= $prevChapter['chapter_id'] ?>">⬅ Chương
            trước</a>
    <?php else: ?>
        <span class="nav-disabled">⬅ Chương trước</span>
    <?php endif; ?>

    <a class="nav-btn" href="index.php?action=comic_detail&id=<?= htmlspecialchars($chapter['comic_id']) ?>">📖 Về chi
        tiết truyện</a>

    <?php if (!empty($nextChapter)): ?>
        <a class="nav-btn" href="index.php?action=chapter_view&chapter_id=<?= $nextChapter['chapter_id'] ?>">Chương tiếp
            ➡</a>
    <?php else: ?>
        <span class="nav-disabled">Chương tiếp ➡</span>
    <?php endif; ?>
</div>