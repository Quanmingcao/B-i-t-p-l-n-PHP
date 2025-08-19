<?php
$comic = $comic ?? ($data['comic'] ?? null);
$firstChapter = $data['firstChapter'] ?? null;

if (!$comic) {
    echo "<p class='error'>Truyện không tồn tại.</p>";
    return;
}
?>

<div class="comic-detail">
    <h1 class="comic-title"><?= htmlspecialchars($comic['title']) ?></h1>
    <div class="comic-grid">
        <img src="<?= htmlspecialchars($comic['cover_image'] ?? 'public/uploads/default-cover.png') ?>" alt="Bìa truyện"
            class="comic-cover">

        <div class="comic-info">
            <h2><?= htmlspecialchars($comic['title']) ?></h2>

            <?php if (!empty($firstChapter) && isset($firstChapter['chapter_id'])): ?>
                <a href="index.php?action=chapter_view&chapter_id=<?= (int)$firstChapter['chapter_id'] ?>" class="read-btn">
                    📖 Đọc từ đầu
                </a>
            <?php else: ?>
                <p class="no-chapter">Truyện này chưa có chapter nào.</p>
            <?php endif; ?>

            <p><strong>Tác giả:</strong> <?= htmlspecialchars($comic['author_name'] ?? 'Chưa rõ') ?></p>
            <p><strong>Thể loại:</strong> <?= htmlspecialchars($comic['genre_name'] ?? 'Chưa rõ') ?></p>
            <p style="color:#4b5563"><?= nl2br(htmlspecialchars($comic['description'] ?? '')) ?></p>
            <p><strong>Lượt xem:</strong> <?= (int)($comic['view_count'] ?? 0) ?></p>
            <p><strong>Lượt tải:</strong> <?= (int)($comic['download_count'] ?? 0) ?></p>

            <a class="download-btn" href="index.php?action=download_comic&id=<?= (int)$comic['comic_id'] ?>">
                ⬇ Tải cả bộ truyện (ZIP)
            </a>
        </div>
    </div>
</div>

<style>
    .comic-detail {
        background: #fff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        max-width: 900px;
        margin: 40px auto;
        font-family: 'Segoe UI', sans-serif;
        color: #333;
    }

    .comic-title {
        text-align: center;
        font-size: 28px;
        color: #6a1b9a;
        margin-bottom: 24px;
    }

    .comic-grid {
        display: grid;
        grid-template-columns: 200px 1fr;
        gap: 24px;
        align-items: start;
    }

    .comic-cover {
        width: 200px;
        height: 280px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #e5e7eb;
    }

    .comic-info h2 {
        margin: 0 0 12px;
        font-size: 22px;
        color: #4b227c;
    }

    .comic-info p {
        margin: 6px 0;
    }

    .description {
        color: #4b5563;
        margin-top: 12px;
        white-space: pre-line;
    }

    .read-btn,
    .download-btn {
        display: inline-block;
        margin-top: 12px;
        background-color: #6a1b9a;
        color: white;
        padding: 10px 16px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
        transition: background-color 0.3s;
    }

    .read-btn:hover,
    .download-btn:hover {
        background-color: #4a148c;
    }

    .no-chapter {
        color: #888;
        font-style: italic;
    }

    .error {
        color: red;
        font-weight: bold;
        text-align: center;
        margin-top: 20px;
    }

    @media (max-width: 600px) {
        .comic-grid {
            grid-template-columns: 1fr;
            text-align: center;
        }

        .comic-cover {
            margin: 0 auto;
        }
    }
</style>