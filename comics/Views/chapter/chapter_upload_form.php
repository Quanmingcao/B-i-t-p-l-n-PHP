<h2>📤 Upload ảnh cho chương: <?= htmlspecialchars($chapter['title']) ?></h2>

<div class="upload-wrapper">
    <form action="index.php?action=chapter_upload_images" method="POST" enctype="multipart/form-data" class="form-box">
        <input type="hidden" name="chapter_id" value="<?= $chapter['chapter_id'] ?>">

        <div class="form-group">
            <label for="images">Chọn ảnh (có thể chọn nhiều):</label>
            <input type="file" id="images" name="images[]" multiple accept="image/*" required>
        </div>

        <button type="submit">📥 Tải lên</button>
    </form>
</div>

<style>
    body {
        background-color: #4b227c;
        font-family: Arial, sans-serif;
        color: #fff;
        margin: 0;
        padding: 0;
    }

    .upload-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 40px 0;
    }

    .form-box {
        background: #fff;
        color: #333;
        border-radius: 10px;
        padding: 25px;
        max-width: 500px;
        width: 100%;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    }

    .form-group {
        margin-bottom: 15px;
    }

    .form-group label {
        display: block;
        font-weight: bold;
        margin-bottom: 8px;
    }

    .form-group input[type="file"] {
        width: 100%;
        padding: 8px;
        border: 1px solid #ccc;
        border-radius: 6px;
        background-color: #f0f0f0;
    }

    button {
        background-color: #3498db;
        color: white;
        padding: 10px 16px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: bold;
        width: 100%;
    }

    button:hover {
        background-color: #2980b9;
    }

    h2 {
        text-align: center;
        margin-top: 30px;
        color: #fff;
    }
</style>