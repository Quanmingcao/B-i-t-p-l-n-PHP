<h2>Danh sách truyện</h2>
<div class="grid">
    <?php foreach ($comics as $c): ?>
        <a class="card" href="index.php?action=comic_detail&id=<?= (int)$c['comic_id'] ?>">
            <img src="<?= htmlspecialchars($c['cover_image'] ?: 'public/assets/placeholder.png') ?>" alt="">
            <div class="title"><?= htmlspecialchars($c['title']) ?></div>
        </a>
    <?php endforeach; ?>
</div>