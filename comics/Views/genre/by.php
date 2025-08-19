<h2 class="genre-heading">📚 Thể loại: <?= htmlspecialchars($genre['name']) ?></h2>

<?php if (empty($comics)): ?>
    <p class="empty-message">Chưa có truyện trong thể loại này.</p>
<?php else: ?>
    <div class="grid">
        <?php foreach ($comics as $c): ?>
            <a class="card" href="index.php?action=comic_detail&id=<?= (int)$c['comic_id'] ?>">
                <img src="<?= htmlspecialchars($c['cover_image'] ?: 'public/assets/placeholder.png') ?>" alt="Bìa truyện">
                <div class="title"><?= htmlspecialchars($c['title']) ?></div>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<style>
    .genre-heading {
        text-align: center;
        font-size: 24px;
        margin: 30px 0 20px;
        color: #2e7d32;
        font-family: 'Segoe UI', sans-serif;
    }

    .empty-message {
        text-align: center;
        font-size: 16px;
        color: #888;
        margin-top: 40px;
    }

    .grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 20px;
        padding: 0 20px;
        max-width: 1000px;
        margin: 0 auto;
    }

    .card {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-decoration: none;
        background-color: #f9f9f9;
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        transition: transform 0.2s, box-shadow 0.3s;
        overflow: hidden;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    .card img {
        width: 100%;
        height: auto;
        object-fit: cover;
        aspect-ratio: 3/4;
    }

    .card .title {
        padding: 10px;
        font-size: 14px;
        font-weight: bold;
        color: #333;
        text-align: center;
    }

    @media (max-width: 600px) {
        .card .title {
            font-size: 13px;
        }
    }
</style>