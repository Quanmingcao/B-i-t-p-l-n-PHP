<h2 class="form-title">📘 Tạo chapter mới cho truyện: <?= htmlspecialchars($comic['title']) ?></h2>

<form action="index.php?action=user_chapters_store" method="post" class="chapter-form">
    <input type="hidden" name="comic_id" value="<?= (int)$comic['comic_id'] ?>">

    <div class="form-group">
        <label for="chapter_number">Số chapter</label>
        <input type="number" id="chapter_number" name="chapter_number" required>
    </div>

    <div class="form-group">
        <label for="title">Tiêu đề</label>
        <input type="text" id="title" name="title" required>
    </div>

    <button type="submit" class="btn">➕ Tạo chapter</button>
</form>

<style>
    body {
        background-color: #f9f9fc;
        font-family: 'Segoe UI', sans-serif;
        color: #333;
    }

    .form-title {
        text-align: center;
        font-size: 24px;
        margin: 30px 0 20px;
        color: #6a1b9a;
    }

    .chapter-form {
        max-width: 500px;
        margin: 0 auto;
        background: #fff;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    .form-group {
        margin-bottom: 16px;
    }

    label {
        display: block;
        font-weight: bold;
        margin-bottom: 6px;
        color: #4b227c;
    }

    input {
        width: 100%;
        padding: 8px;
        border: 1px solid #ccc;
        border-radius: 6px;
        background-color: #fdfdfd;
        transition: border-color 0.3s;
    }

    input:focus {
        border-color: #6a1b9a;
        outline: none;
    }

    .btn {
        margin-top: 10px;
        padding: 10px 16px;
        background: #6a1b9a;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: bold;
        width: 100%;
        transition: background-color 0.3s;
    }

    .btn:hover {
        background: #4a148c;
    }
</style>