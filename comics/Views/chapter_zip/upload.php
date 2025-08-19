<h2>Upload ZIP cho Chapter: <?= htmlspecialchars($chapter['name']) ?></h2>
<p>Series: <?= htmlspecialchars($series['title']) ?></p>

<?php if (!empty($_SESSION['flash'])): ?>
    <div style="color:green"><?= $_SESSION['flash'];
                                unset($_SESSION['flash']); ?></div>
<?php endif; ?>

<form action="index.php?route=chapter_zip/processUpload&id=<?= (int)$chapter['id'] ?>" method="post"
    enctype="multipart/form-data">
    <label>Chọn file ZIP/CBZ:</label>
    <input type="file" name="zip_file" accept=".zip,.cbz" required>
    <br><br>
    <button type="submit">Upload</button>
</form>