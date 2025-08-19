<h1>Cập nhật chương</h1>

<?php if (!empty($error)): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="POST" action="index.php?action=chapter_update" class="form-box">
    <input type="hidden" name="chapter_id" value="<?= (int)$chapter['id'] ?>">

    <div class="form-group">
        <label for="title">Tiêu đề chương:</label>
        <input type="text" id="title" name="title" value="<?= htmlspecialchars($chapter['title']) ?>" required>
    </div>

    <div class="form-group">
        <label for="chapter_number">Số chương:</label>
        <input type="number" id="chapter_number" name="chapter_number"
            value="<?= htmlspecialchars($chapter['chapter_number']) ?>" required>
    </div>

    <button type="submit">💾 Cập nhật chương</button>
</form>

<style>
    .form-box {
        background: #fff;
        border: 1px solid #ddd;
        padding: 20px;
        max-width: 400px;
        border-radius: 8px;
        margin-top: 15px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    }

    .form-group {
        margin-bottom: 12px;
    }

    .form-group label {
        display: block;
        font-weight: bold;
        margin-bottom: 6px;
    }

    .form-group input {
        width: 100%;
        padding: 8px;
        border: 1px solid #ccc;
        border-radius: 6px;
    }

    button {
        background: #4b227c;
        color: #fff;
        padding: 10px 15px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: bold;
    }

    button:hover {
        background: #37185e;
    }

    .error {
        color: red;
        font-weight: bold;
        margin-bottom: 10px;
    }
</style>