<div class="container">
    <h2>📚 Danh sách chapter của truyện: <?= htmlspecialchars($comic['title']) ?></h2>

    <a href="index.php?action=user_chapters_create&comic_id=<?= $comic['comic_id'] ?>" class="btn create-btn">
        ➕ Tạo chapter mới
    </a>

    <table class="chapter-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Số chapter</th>
                <th>Tiêu đề</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($chapters as $chapter): ?>
                <tr>
                    <td><?= $chapter['chapter_id'] ?></td>
                    <td><?= $chapter['chapter_number'] ?></td>
                    <td><?= htmlspecialchars($chapter['title']) ?></td>
                    <td>
                        <a href="index.php?action=user_chapter_images_upload_form&chapter_id=<?= $chapter['chapter_id'] ?>"
                            class="btn action-btn">📤 Upload ảnh</a>
                        <a href="index.php?action=user_chapter_edit_images&chapter_id=<?= $chapter['chapter_id'] ?>"
                            class="btn action-btn">🛠️ Sửa ảnh</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<style>
    .container {
        max-width: 1000px;
        margin: 30px auto;
        padding: 20px;
        font-family: 'Segoe UI', sans-serif;
        background-color: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    h2 {
        text-align: center;
        margin-bottom: 24px;
        color: #6a1b9a;
        font-size: 24px;
    }

    .btn {
        display: inline-block;
        padding: 8px 14px;
        margin: 6px 4px;
        background-color: #6a1b9a;
        color: white;
        text-decoration: none;
        border-radius: 6px;
        font-size: 14px;
        font-weight: bold;
        transition: background-color 0.3s;
    }

    .btn:hover {
        background-color: #4a148c;
    }

    .create-btn {
        margin-bottom: 16px;
    }

    .chapter-table {
        width: 100%;
        border-collapse: collapse;
        overflow-x: auto;
    }

    .chapter-table th,
    .chapter-table td {
        border: 1px solid #ddd;
        padding: 12px;
        text-align: center;
    }

    .chapter-table th {
        background-color: #f3e5f5;
        color: #4b227c;
    }

    .chapter-table tr:hover {
        background-color: #fafafa;
    }

    @media (max-width: 768px) {
        .btn {
            padding: 6px 10px;
            font-size: 12px;
        }

        .chapter-table th,
        .chapter-table td {
            padding: 8px;
        }
    }
</style>