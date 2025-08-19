<h1>Kết quả tìm kiếm cho: "<?= htmlspecialchars($_GET['keyword']) ?>"</h1>

<?php if (!empty($results)): ?>
    <div class="comic-grid">
        <?php foreach ($results as $comic): ?>
            <div class="comic-item">
                <a href="index.php?action=comic_detail&id=<?= $comic['comic_id'] ?>">
                    <?php if (!empty($comic['cover_image'])): ?>
                        <img src="<?= htmlspecialchars($comic['cover_image']) ?>" alt="<?= htmlspecialchars($comic['title']) ?>">
                    <?php else: ?>
                        <img src="assets/default_cover.jpg" alt="Không có ảnh bìa">
                    <?php endif; ?>
                    <p><?= htmlspecialchars($comic['title']) ?></p>
                    <small>Tác giả: <?= htmlspecialchars($comic['author_name'] ?? 'Không rõ') ?></small><br>
                    <small>Thể loại: <?= htmlspecialchars($comic['genre_name'] ?? 'Không rõ') ?></small>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <p>Không tìm thấy truyện nào phù hợp với từ khóa "<strong><?= htmlspecialchars($_GET['keyword']) ?></strong>".</p>
<?php endif; ?>