<style>
    body {
        font-family: Arial, sans-serif;
        background: #f4f6f9;
    }

    .form-wrapper {
        max-width: 450px;
        margin: 30px auto;
        padding: 25px;
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
    }

    .form-wrapper h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #333;
    }

    .form-wrapper label {
        font-weight: bold;
        margin-bottom: 5px;
        display: block;
        color: #444;
    }

    .form-wrapper input[type="number"],
    .form-wrapper input[type="text"] {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 6px;
        transition: 0.2s;
    }

    .form-wrapper input:focus {
        border-color: #4b227c;
        outline: none;
        box-shadow: 0 0 4px rgba(75, 34, 124, 0.4);
    }

    .form-wrapper button {
        width: 100%;
        padding: 12px;
        background: #4b227c;
        color: #fff;
        font-size: 16px;
        font-weight: bold;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        transition: background 0.2s;
    }

    .form-wrapper button:hover {
        background: #4b227c;
    }
</style>

<div class="form-wrapper">
    <h2>Thêm chương mới cho truyện: <?= htmlspecialchars($comic['title']) ?></h2>

    <form action="index.php?action=chapter_create" method="POST">
        <input type="hidden" name="comic_id" value="<?= $comic['comic_id'] ?>">

        <label for="chapter_number">Số chương:</label>
        <input type="number" name="chapter_number" id="chapter_number" required>

        <label for="title">Tiêu đề chương:</label>
        <input type="text" name="title" id="title" required>

        <button type="submit">📥 Lưu chương</button>
    </form>
</div>