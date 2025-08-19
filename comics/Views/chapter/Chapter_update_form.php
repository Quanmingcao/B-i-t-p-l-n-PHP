<h2>Upload ảnh cho chương: <?= htmlspecialchars($chapter['title']) ?></h2>

<form action="index.php?action=chapter_upload_images" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="chapter_id" value="<?= $chapter['chapter_id'] ?>">
    <input type="file" name="images[]" multiple required>
    <button type="submit">Upload</button>
</form>