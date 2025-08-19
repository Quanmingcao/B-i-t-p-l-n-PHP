<!-- views/comics/detail.php (nút tải toàn bộ) -->
<?php if (!empty($comic)): ?>
    <h1><?= htmlspecialchars($comic['title']) ?></h1>
    <!-- các thông tin khác -->
    <a class="btn btn-primary" href="index.php?action=download_comic&id=<?= urlencode($comic['comic_id']) ?>">
        ⬇ Tải cả bộ truyện về (ZIP)
    </a>
<?php endif; ?>