<h2 class="genre-title">📂 Thể loại</h2>

<ul class="taglist">
    <?php foreach ($genre as $g): ?>
        <li>
            <a href="index.php?action=genre_view&id=<?= (int)$g['id'] ?>">
                <?= htmlspecialchars($g['name']) ?>
            </a>
        </li>
    <?php endforeach; ?>
</ul>

<style>
    .genre-title {
        text-align: center;
        font-size: 22px;
        margin: 30px 0 20px;
        color: #6a1b9a;
        font-family: 'Segoe UI', sans-serif;
    }

    .taglist {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        justify-content: center;
        padding: 0;
        list-style: none;
        margin: 0 auto;
        max-width: 800px;
    }

    .taglist li a {
        display: inline-block;
        padding: 8px 14px;
        background-color: #f3e5f5;
        color: #4b227c;
        border-radius: 20px;
        text-decoration: none;
        font-weight: bold;
        font-size: 14px;
        transition: background-color 0.3s, transform 0.2s;
    }

    .taglist li a:hover {
        background-color: #6a1b9a;
        color: #fff;
        transform: scale(1.05);
    }

    @media (max-width: 600px) {
        .taglist li a {
            font-size: 13px;
            padding: 6px 12px;
        }
    }
</style>